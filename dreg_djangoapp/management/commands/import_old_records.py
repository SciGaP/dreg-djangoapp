"""Copies dREG's runs, projects and applications into the records plugin, once, when its portal moves to the shared one.

Reads the tables django_airavata_api_cached* of dREG's own portal and the run records in
<user's folder>/.experiments, and changes neither. Files stay where they are and get an address.
"""
import ast
import glob
import json
import os
import re
from datetime import timezone

from airavata.model.appcatalog.appinterface.ttypes import (
    ApplicationInterfaceDescription
)
from airavata.model.application.io.ttypes import DataType
from airavata.model.experiment.ttypes import ExperimentModel
from airavata_django_portal_sdk.plugin_local_records import entries
from airavata_django_portal_sdk.plugin_local_records.convert import (
    from_json,
    to_json
)
from airavata_django_portal_sdk.plugin_local_records.models import (
    Entry,
    Project,
    Run
)
from airavata_django_portal_sdk.plugin_local_records.records import _file_uri
from django.conf import settings
from django.core.management.base import BaseCommand, CommandError
from django.db import connection, transaction

IN_PROGRESS = ('READY', 'QUEUED', 'EXECUTING', 'CANCELING')
ALL_RESULTS = {'name': 'Results', 'type': DataType.URI_COLLECTION, 'value': 'results/*', 'isRequired': True}


def rows(table, order='id'):
    with connection.cursor() as cursor:
        cursor.execute(f'SELECT * FROM django_airavata_api_cached{table} ORDER BY {order}')
        names = [column[0] for column in cursor.description]
        return [dict(zip(names, values)) for values in cursor.fetchall()]


def as_json(text):
    """The old portal stored some settings as Python prints them."""
    return json.dumps(ast.literal_eval(text)) if text and text.startswith("{'") else text


def add_entry(kind, entry_id, data):
    entries.save(kind, entry_id, from_json(entries.KINDS[kind][0], data))


def import_applications():
    for module in rows('applicationmodule'):
        add_entry('module', module['app_module_id'], {
            'appModuleName': module['app_module_name'], 'appModuleVersion': module['app_module_version'],
            'appModuleDescription': module['app_module_description']})

    modules, inputs, outputs = rows('appinterfacemodule'), rows('appinput', 'input_order, id'), rows('appoutput')
    interfaces = {}
    for row in rows('applicationinterface'):  # one is there twice: the first counts
        interfaces.setdefault(row['application_interface_id'], row)
    for interface_id, row in interfaces.items():

        def of_this(table):
            return [r for r in table if r['application_interface_id'] == row['id']]

        add_entry('interface', interface_id, {
            'applicationName': row['application_name'], 'applicationDescription': row['application_description'],
            'archiveWorkingDirectory': bool(row['archive_working_directory']),
            'hasOptionalFileInputs': bool(row['has_optional_file_inputs']),
            'applicationModules': [r['module_id'] for r in of_this(modules)],
            'applicationInputs': [{
                'name': r['name'], 'type': r['type'], 'value': r['value'], 'metaData': as_json(r['meta_data']),
                'applicationArgument': r['application_argument'], 'inputOrder': r['input_order'],
                'userFriendlyDescription': r['user_friendly_description'], 'isRequired': bool(r['is_required']),
                'requiredToAddedToCommandLine': bool(r['required_to_added_to_cmd_line']),
                'isReadOnly': bool(r['is_read_only'])} for r in of_this(inputs)],
            'applicationOutputs': [ALL_RESULTS] + [output(r) for r in of_this(outputs)]})


def output(row):
    data = {'name': row['name'], 'type': row['type'], 'metaData': row['meta_data_json'],
            'isRequired': bool(row['is_required'])}
    if row['value']:  # out.dREG.infp.bw, where the user may choose another prefix than "out"
        data.update(type=DataType.URI, value=re.sub(r'^out\.', 'results/*.', row['value']))
    return data


def import_cluster():
    """Only what the deployments use; the other clusters are gone."""
    queues = {}
    deployments = rows('applicationdeployment')
    used = {row['compute_host_id'] for row in deployments}
    for row in rows('computeresource'):
        if row['compute_resource_id'] in used:
            old = json.loads(row['rpc_json'])
            queues.update({queue['queueName']: queue for queue in old['batchQueues']})
            add_entry('cluster', row['compute_resource_id'], {
                'hostName': row['host_name'], 'enabled': True, 'batchQueues': old['batchQueues'],
                'resourceDescription': old.get('resourceDescription')})
    for row in deployments:
        old = json.loads(row['response_json'])
        add_entry('deployment', row['app_deployment_id'], {
            'appModuleId': row['app_module_id'], 'computeHostId': row['compute_host_id'], 'parallelism': 0,
            'executablePath': row['executable_path'], 'appDeploymentDescription': row['app_deployment_description'],
            'defaultQueueName': row['default_queue_name'], 'defaultCPUCount': row['default_cpu_count'],
            'defaultWalltime': row['default_walltime'],
            # Some ask for more nodes than their queue has
            'defaultNodeCount': min(row['default_node_count'], queues[row['default_queue_name']]['maxNodes']),
            **{field: old.get(field) for field in ('moduleLoadCmds', 'preJobCommands', 'postJobCommands')}})
    for row in rows('groupresourceprofile'):
        if row['compute_resource_id'] in used:
            add_entry('profile', row['group_resource_profile_id'], {
                'groupResourceProfileName': row['group_resource_profile_name'], 'computePreferences': [{
                    'computeResourceId': row['compute_resource_id'], 'loginUserName': row['login_name'],
                    'groupResourceProfileId': row['group_resource_profile_id'],
                    'scratchLocation': row['scratch_location']}]})


def import_projects():
    for row in rows('project'):
        created = row['creation_time']
        Project.objects.create(
            project_id=row['project_id'], owner=row['owner'], name=row['name'], description=row['description'],
            creation_time=int(created.replace(tzinfo=timezone.utc).timestamp() * 1000) if created else 0)


def project_of(row):
    """Each user has projects of their own now; the old portal put most runs into one shared project."""
    owner, project_id = row['user_name'], row['project_id']
    name = re.sub(r'_[0-9a-f-]{36}$', '', project_id).replace('_', ' ')
    if Project.objects.filter(project_id=project_id).exclude(owner=owner).exists():
        project_id, name = 'Default_Project_' + owner, 'Default Project'
    return Project.objects.get_or_create(project_id=project_id, defaults={
        'owner': owner, 'name': name, 'creation_time': row['creation_time']})[0]


def input_uri(owner, home, folder, uri):
    path = uri.removeprefix('airavata-dp://')
    if not os.path.realpath(path).startswith(os.path.realpath(home) + os.sep):
        raise CommandError(f'The input {path} is outside the folder of {owner}')
    # A later upload of the same name replaced the file at this path; the run has its own copy
    copy = os.path.join(folder, os.path.basename(path))
    return _file_uri(owner, copy if os.path.isfile(copy) else path)


def import_run(row, parameters):
    owner = row['user_name']  # "username" is only who looked at it
    home = os.path.join(settings.GATEWAY_DATA_STORE_DIR, owner)
    folder = os.path.join(home, row['project_id'], row['experiment_id'])
    record = os.path.join(home, '.experiments', row['experiment_id'] + '.json')
    data = {'userConfigurationData': {'computationalResourceScheduling': {
        'resourceHostId': row['resource_host_id'], 'queueName': row['job_queue'], 'nodeCount': row['job_node'],
        'totalCPUCount': row['job_cpu'], 'wallTimeLimit': row['job_walltime'],
        'totalPhysicalMemory': row['job_memory']}}, 'experimentInputs': []}
    if os.path.isfile(record):
        with open(record) as f:
            old = json.load(f)
        data.update({field: old[field] for field in ('userConfigurationData', 'experimentInputs', 'emailAddresses',
                                                     'enableEmailNotification') if old.get(field)})
        if row['experiment_status'] in IN_PROGRESS:
            raise CommandError(f"Run {row['experiment_id']} is in progress: wait for it")
    else:
        data['experimentInputs'] = [{'name': name, 'value': value}
                                    for name, value in parameters.get(row['experiment_id'], [])]
        if row['experiment_status'] in IN_PROGRESS:
            row = {**row, 'experiment_status': 'CANCELED', 'job_error': 'Its settings are lost'}
    data['userConfigurationData']['experimentDataDir'] = folder

    application = Entry.objects.filter(kind='interface', entry_id=row['execution_id']).first()
    interface = entries.load(application) if application else ApplicationInterfaceDescription(  # deleted since
        applicationInputs=[], applicationOutputs=[])
    defined = {i.name: to_json(i) for i in interface.applicationInputs}
    data['experimentInputs'] = [{'type': DataType.STRING, **item, 'inputOrder': order, **defined.get(item['name'], {}),
                                 'value': item.get('value')} for order, item in enumerate(data['experimentInputs'])]
    for item in data['experimentInputs']:
        if item['type'] in (DataType.URI, DataType.URI_COLLECTION) and item.get('value'):
            item['value'] = ','.join(input_uri(owner, home, folder, uri) for uri in item['value'].split(','))
    data['experimentOutputs'] = [to_json(o) for o in interface.applicationOutputs]
    for item in data['experimentOutputs']:
        pattern = item.get('value') or {DataType.STDOUT: 'stdout.txt', DataType.STDERR: 'stderr.txt'}[item['type']]
        paths = sorted(filter(os.path.isfile, glob.glob(os.path.join(glob.escape(folder), pattern))))
        if paths:
            item['value'] = ','.join(_file_uri(owner, path) for path in paths)
    Run.objects.create(
        experiment_id=row['experiment_id'], owner=owner, project=project_of(row), name=row['name'],
        description=row['description'], application=row['execution_id'], cluster=row['resource_host_id'],
        creation_time=row['creation_time'], state=row['experiment_status'],
        state_time=row['status_update_time'] or row['creation_time'], job_id=row['job_id'] or '',
        error=row['job_error'] or '', data=to_json(from_json(ExperimentModel, data)))


class Command(BaseCommand):
    help = "Import dREG's old runs, projects and applications, once"

    @transaction.atomic
    def handle(self, **options):
        if Run.objects.exists() or Entry.objects.exists():
            raise CommandError('There are records already')
        import_applications()
        import_cluster()
        import_projects()
        runs, parameters = rows('experimentsummary'), {}
        for row in rows('experimentparameter'):
            parameters.setdefault(row['experiment_id'], []).append((row['param'], row['value']))
        for row in runs:
            import_run(row, parameters)
        self.stdout.write(f'Imported {len(runs)} runs, {Project.objects.count()} projects '
                          f'and {Entry.objects.count()} entries')
