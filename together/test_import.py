"""Imports small copies of the tables of dREG's old portal, with the oddities they have."""
import json
import os
import tempfile
from datetime import datetime

from airavata.model.application.io.ttypes import DataType
from airavata.model.security.ttypes import AuthzToken
from airavata_django_portal_sdk.plugin_local_records.models import (
    Entry,
    Project,
    Run
)
from airavata_django_portal_sdk.plugin_local_records.records import Records
from django.core.management import CommandError, call_command
from django.db import connection
from django.test import TestCase, override_settings

UUID = '_00000000-0000-0000-0000-000000000000'
OLD = {
    'applicationmodule': [{'app_module_id': 'mod', 'app_module_name': 'App', 'app_module_version': '1.0',
                           'app_module_description': None}],
    'applicationinterface': [{'application_interface_id': 'app', 'application_name': name,
                              'application_description': None, 'archive_working_directory': 0,
                              'has_optional_file_inputs': 0} for name in ('App', 'Second')],
    'appinterfacemodule': [{'application_interface_id': 1, 'module_id': 'mod'}],
    'appinput': [{'application_interface_id': 1, 'name': name, 'type': type, 'value': '', 'meta_data': "{'a': True}",
                  'application_argument': name, 'input_order': order, 'user_friendly_description': '',
                  'is_required': 1, 'required_to_added_to_cmd_line': 1, 'is_read_only': 0}
                 for order, (name, type) in enumerate((('plus', 3), ('prefix', 0)))],
    'experimentparameter': [{'experiment_id': 'older', 'param': 'prefix', 'value': 'mine'},
                            {'experiment_id': 'retired', 'param': 'x', 'value': '1'}],
    'appoutput': [{'application_interface_id': 1, 'name': name, 'type': type, 'value': value, 'is_required': 0,
                   'meta_data_json': None} for name, type, value in (('Sites', 5, 'out.sites.bw'), ('Log', 5, None))],
    'computeresource': [{'compute_resource_id': host, 'host_name': host + '.example.org', 'rpc_json': json.dumps(
        {'hostName': 'Short', 'batchQueues': [{'queueName': 'GPU', 'maxNodes': 1}]})} for host in ('new', 'gone')],
    'applicationdeployment': [{
        'app_deployment_id': 'dep', 'app_module_id': 'mod', 'compute_host_id': 'new', 'executable_path': '/opt/app',
        'app_deployment_description': None, 'default_queue_name': 'GPU', 'default_node_count': 4,
        'default_cpu_count': 10, 'default_walltime': 600, 'response_json': json.dumps(
            {'moduleLoadCmds': [{'command': '#SBATCH --gpus=1', 'commandOrder': 0}]})}],
    'groupresourceprofile': [{
        'group_resource_profile_id': 'grp', 'group_resource_profile_name': 'Default', 'compute_resource_id': host,
        'login_name': login, 'scratch_location': '/scratch'} for host, login in (('new', 'portal'), (None, None))],
    'project': [{'project_id': 'Shared', 'owner': 'admin1', 'name': 'Default Project', 'description': None,
                 'creation_time': datetime(2025, 1, 2)}],
}


def run(run_id, user_name, project_id, status, **fields):
    return {'experiment_id': run_id, 'username': user_name, 'user_name': user_name, 'project_id': project_id,
            'name': run_id, 'description': None, 'execution_id': 'app', 'resource_host_id': 'new', 'job_queue': 'GPU',
            'job_node': 1, 'job_cpu': 1, 'job_walltime': 30, 'job_memory': 0, 'experiment_status': status,
            'job_id': '7', 'job_error': '', 'creation_time': 1000, 'status_update_time': 2000, **fields}


class ImportTests(TestCase):

    def setUp(self):
        self.home = self.enterContext(tempfile.TemporaryDirectory())
        self.enterContext(override_settings(GATEWAY_DATA_STORE_DIR=self.home))
        self.folder = os.path.join(self.home, 'alice1', 'Shared', 'done')
        os.makedirs(os.path.join(self.folder, 'results'))
        os.makedirs(os.path.join(self.home, 'alice1', '.experiments'))
        os.makedirs(os.path.join(self.home, 'alice1', 'tmp'))
        for name in ('../../tmp/plus.bw', 'plus.bw', 'results/mine.sites.bw', 'results/mine.tar.gz'):
            open(os.path.join(self.folder, name), 'w').close()
        self.write_record('done', self.home + '/alice1/tmp/plus.bw')

    def write_record(self, run_id, path):
        with open(os.path.join(self.home, 'alice1', '.experiments', run_id + '.json'), 'w') as f:
            json.dump({'experimentInputs': [{'name': 'plus', 'type': 3, 'value': 'airavata-dp://' + path},
                                            {'name': 'dropped', 'type': 0, 'value': '1'}],
                       'userConfigurationData': {'groupResourceProfileId': 'grp', 'computationalResourceScheduling': {
                           'resourceHostId': 'new', 'queueName': 'GPU'}}, 'jobs': [], 'creationTime': '2025'}, f)

    def import_runs(self, *runs):
        with connection.cursor() as cursor:
            for table, old in {**OLD, 'experimentsummary': runs}.items():
                name, columns = 'django_airavata_api_cached' + table, ', '.join(old[0])
                cursor.execute(f'CREATE TABLE {name} (id integer PRIMARY KEY, {columns})'.replace(
                    'creation_time', 'creation_time timestamp' if table == 'project' else 'creation_time'))
                cursor.executemany(f'INSERT INTO {name} ({columns}) VALUES ({", ".join(["%s"] * len(old[0]))})',
                                   [list(row.values()) for row in old])
        call_command('import_old_records', stdout=open(os.devnull, 'w'))

    def test_import(self):
        self.import_runs(
            run('done', 'alice1', 'Shared', 'COMPLETED'),
            run('older', 'bob', 'My_project' + UUID, 'FAILED', username='admin1', job_error='why', job_id=None),
            run('retired', 'bob', 'My_project' + UUID, 'FAILED', execution_id='deleted'),
            run('stuck', 'bob', 'My_project' + UUID, 'READY'))
        alice, api = AuthzToken(accessToken='', claimsMap={'userName': 'alice1'}), Records()
        done = api.getExperiment(alice, 'done')
        self.assertEqual((done.projectId, done.userConfigurationData.experimentDataDir),
                         ('Default_Project_alice1', self.folder))
        names = [{api.getDataProduct(alice, uri).productName for uri in (item.value or '').split(',') if uri}
                 for item in done.experimentInputs[:1] + done.experimentOutputs]
        self.assertEqual(names, [{'plus.bw'}, {'mine.sites.bw', 'mine.tar.gz'}, {'mine.sites.bw'}, set()])
        self.assertEqual(done.experimentStatus[0].timeOfStateChange, 2000)
        self.assertEqual([(i.name, i.inputOrder) for i in done.experimentInputs], [('plus', 0), ('dropped', 1)])
        # Not the file of the same name that the user uploaded later
        self.assertEqual(api.getDataProduct(alice, done.experimentInputs[0].value).replicaLocations[0].filePath
                         .partition('/alice1/')[2], 'Shared/done/plus.bw')

        self.assertEqual(list(Run.objects.filter(owner='bob').order_by('pk').values_list('state', 'error')),
                         [('FAILED', 'why'), ('FAILED', ''), ('CANCELED', 'Its settings are lost')])
        older = api.getExperiment(AuthzToken(accessToken='', claimsMap={'userName': 'bob'}), 'older')
        self.assertEqual([(i.name, i.value) for i in older.experimentInputs], [('prefix', 'mine')])
        self.assertEqual([(i['name'], i['type']) for i in Run.objects.get(pk='retired').data['experimentInputs']],
                         [('x', DataType.STRING)])
        self.assertEqual(Entry.objects.get(pk='app').data['applicationInputs'][0]['metaData'], '{"a": true}')
        self.assertEqual(Project.objects.get(owner='bob').name, 'My project')
        self.assertEqual({e.pk for e in Entry.objects.all()}, {'mod', 'app', 'new', 'dep', 'grp'})
        self.assertEqual(Entry.objects.get(pk='new').data['hostName'], 'new.example.org')
        self.assertEqual(Entry.objects.get(pk='dep').data['defaultNodeCount'], 1)
        with self.assertRaisesMessage(CommandError, 'already'):
            call_command('import_old_records')

    def test_run_in_progress_stops_the_import(self):
        with self.assertRaisesMessage(CommandError, 'in progress'):
            self.import_runs(run('done', 'alice1', 'Shared', 'EXECUTING'))
        self.assertFalse(Entry.objects.exists())

    def test_input_of_another_user_stops_the_import(self):
        self.write_record('done', self.home + '/bob/plus.bw')
        with self.assertRaisesMessage(CommandError, 'outside the folder'):
            self.import_runs(run('done', 'alice1', 'Shared', 'COMPLETED'))
