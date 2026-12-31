"""Walks through a portal that uses all the plugins. The cluster is not part of it."""
import json
import os
import re
import tempfile
from unittest import mock
from urllib.parse import unquote

from airavata.api.error.ttypes import AuthorizationException
from airavata.model.application.io.ttypes import DataType
from airavata_django_portal_sdk import services
from airavata_django_portal_sdk.plugin_local_jobsub import jobs
from airavata_django_portal_sdk.plugin_local_jobsub.models import Job
from airavata_django_portal_sdk.plugin_local_records.models import Entry, Run
from django.contrib.auth.hashers import PBKDF2PasswordHasher, make_password
from django.contrib.auth.models import User
from django.core import mail
from django.core.files.uploadedfile import SimpleUploadedFile
from django.test import Client, TestCase, override_settings
from plugin_local_accounts import clients as accounts
from plugin_local_accounts.models import Membership, Profile

PASSWORD = 'Testpass1!'


def add_user(name, **fields):
    Profile.objects.create(username=name, user_id=name, email=name + '@example.org', first_name=name,
                           last_name='Test', password=make_password(PASSWORD), **fields)


class Portal(Client):
    """Signs in, and sends JSON."""

    def __init__(self, username, password=PASSWORD):
        super().__init__(HTTP_ACCEPT='text/html,application/json')
        self.signed_in = self.post('/auth/handle_login', {
            'username': username, 'password': password, 'login_type': 'password'}).status_code == 302

    def send(self, method, url, /, **data):
        return getattr(self, method)(url, json.dumps(data), content_type='application/json')


URI, STRING = DataType.URI, DataType.STRING
ENTRIES = (
    ('mod', 'module', {'appModuleName': 'dREG'}),
    ('app', 'interface', {
        'applicationName': 'dREG', 'applicationModules': ['mod'], 'applicationInputs': [
            {'name': 'plus', 'type': URI, 'inputOrder': 1, 'isRequired': True, 'requiredToAddedToCommandLine': True},
            {'name': 'Output prefix', 'type': STRING, 'inputOrder': 2, 'value': 'out',
             'requiredToAddedToCommandLine': True},
            {'name': 'minus', 'type': URI, 'inputOrder': 0, 'applicationArgument': '--minus',
             'requiredToAddedToCommandLine': True}],
        'applicationOutputs': [
            {'name': 'peaks', 'type': URI, 'value': 'results/*.tar.gz', 'isRequired': True},
            {'name': 'tracks', 'type': DataType.URI_COLLECTION, 'value': 'results/*.bw',
             'metaData': json.dumps({'output-view-providers': ['dreg-genome-browser']})}]}),
    ('dep', 'deployment', {'appModuleId': 'mod', 'computeHostId': 'cluster', 'parallelism': 0,
                           'executablePath': '/opt/dreg.sh', 'moduleLoadCmds': [{'command': '#SBATCH --gpus=1'}]}),
    ('cluster', 'cluster', {'hostName': 'cluster.example.org', 'batchQueues': [
        {'queueName': 'GPU', 'maxRunTime': 720, 'maxNodes': 1}]}),
    ('default', 'profile', {'groupResourceProfileName': 'Default', 'computePreferences': [{
        'computeResourceId': 'cluster', 'loginUserName': 'dreg', 'scratchLocation': '/scratch'}]}),
)


class PortalTests(TestCase):

    @classmethod
    def setUpTestData(cls):
        add_user('alice1')
        add_user('mallory')
        add_user('admin1', is_superuser=True)
        for entry_id, kind, data in ENTRIES:
            Entry.objects.create(entry_id=entry_id, kind=kind, data=data)

    def setUp(self):
        files = override_settings(GATEWAY_DATA_STORE_DIR=self.enterContext(tempfile.TemporaryDirectory()))
        self.enterContext(files)

    def make_run(self, portal, project=None, prefix='out', name='dREG on Dec 30, 2026 10:30 AM'):
        upload = portal.post('/api/upload', {'file': SimpleUploadedFile('plus.bw', b'0123456789')})
        inputs = portal.get('/api/application-interfaces/app/').json()['applicationInputs']
        project = project or portal.get('/api/projects/list_all/').json()[0]['projectID']
        inputs = {i['name']: i for i in inputs}
        inputs['plus']['value'], inputs['Output prefix']['value'] = upload.json()['data-product']['productUri'], prefix
        response = portal.send(
            'post', '/api/experiments/', experimentName=name, projectId=project, executionId='app',
            experimentType=0, experimentInputs=[{k: v for k, v in i.items() if v is not None} for i in inputs.values()],
            experimentOutputs=[], experimentStatus=[], errors=[], processes=[], emailAddresses=[],
            userConfigurationData={'airavataAutoSchedule': False, 'groupResourceProfileId': 'default',
                                   'computationalResourceScheduling': {
                                       'resourceHostId': 'cluster', 'queueName': 'GPU', 'nodeCount': 1,
                                       'totalCPUCount': 1, 'wallTimeLimit': 30, 'totalPhysicalMemory': 0}})
        self.assertEqual(response.status_code, 201, response.content)
        return Run.objects.get(experiment_id=response.json()['experimentId'])

    def launch(self, portal, run):
        response = portal.send('post', f'/api/experiments/{run.experiment_id}/launch/').json()
        run.refresh_from_db()
        return response['success']

    def test_account(self):
        new, address = Client(HTTP_ACCEPT='text/html'), 'new@example.org'
        new.post('/auth/create-account', {
            'username': 'newuser', 'email': address, 'email_again': address, 'first_name': 'N', 'last_name': 'U',
            'password': PASSWORD, 'password_again': PASSWORD})
        self.assertFalse(Portal('newuser').signed_in)
        new.get(re.search(r'/auth/verify-email/[^\s"<]+', mail.outbox[-1].body)[0])
        portal = Portal('newuser')
        self.assertTrue(portal.signed_in)
        self.assertEqual(portal.get('/api/projects/').status_code, 200)

        new.post('/auth/forgot-password/', {'username': 'newuser'})
        link = re.search(r'/auth/reset-password/[^\s"<]+', mail.outbox[-1].body)[0]
        new.post(link, {'password': 'Otherpass2!', 'password_again': 'Otherpass2!'})
        self.assertFalse(Portal('newuser').signed_in)
        self.assertTrue(Portal('newuser', 'Otherpass2!').signed_in)
        self.assertNotEqual(portal.get('/api/projects/').status_code, 200, 'older sessions must end')

    def test_sign_in_refused(self):
        self.assertFalse(Portal('alice1', 'wrong').signed_in)
        Profile.objects.filter(user_id='mallory').update(is_active=False)
        self.assertFalse(Portal('mallory').signed_in)
        self.assertIn(Client().get('/api/projects/', HTTP_AUTHORIZATION='Bearer local').status_code, (401, 403))

    def test_old_password_hash_is_renewed_once(self):
        old = PBKDF2PasswordHasher().encode(PASSWORD, 'salt', 1000)
        Profile.objects.filter(user_id='alice1').update(password=old)
        portal = Portal('alice1')
        self.assertTrue(portal.signed_in)
        self.assertFalse(Portal('alice1', 'wrong').signed_in)
        self.assertEqual(portal.get('/api/projects/').status_code, 200, 'a wrong password must not end the session')

    def test_account_only_in_the_portal(self):
        User.objects.create_superuser('root1', 'root@example.org', PASSWORD)
        self.assertTrue(Portal('root1').signed_in)
        self.assertTrue(Profile.objects.get(user_id='root1').is_superuser)

    def test_pages(self):
        portal = Portal('alice1')
        project = portal.send('post', '/api/projects/', name='P1', description='').json()['projectID']
        run = self.make_run(portal, project)
        run_id = run.experiment_id
        for url in ('/workspace/dashboard', '/workspace/projects', f'/workspace/projects/{project}/',
                    '/workspace/experiments', f'/workspace/experiments/{run_id}/',
                    f'/workspace/experiments/{run_id}/edit', '/workspace/applications/mod/create_experiment',
                    '/workspace/storage/~/', '/auth/user-profile/', '/groups/', '/api/projects/list_all/',
                    f'/api/projects/{project}/experiments/', '/api/experiment-search/?limit=5&STATUS=CREATED',
                    f'/api/experiments/{run_id}/', f'/api/full-experiments/{run_id}/',
                    f'/api/experiments/{run_id}/jobs/', '/api/user-storage/~/', '/api/applications/',
                    '/api/applications/list_all/', '/api/applications/mod/application_interface/',
                    '/api/applications/mod/application_deployments/', '/api/application-deployments/dep/queues/',
                    '/api/application-interfaces/app/compute_resources/', '/api/compute-resources/cluster/',
                    '/api/compute-resources/all_names/', '/api/group-resource-profiles/', '/api/groups/',
                    '/api/user-profiles/', f'/api/shared-entities/{run_id}/', '/api/workspace-preferences'):
            self.assertEqual(portal.get(url, follow=True).status_code, 200, url)
        admin = Portal('admin1')
        times = 'fromTime=2020-01-01T00:00:00.000Z&toTime=2100-01-01T00:00:00.000Z'
        for url in ('/admin/applications/', '/admin/users/', '/admin/experiment-statistics/',
                    '/api/iam-user-profiles/', '/api/iam-user-profiles/alice1/', '/api/groups/',
                    f'/api/experiment-statistics?{times}'):
            self.assertEqual(admin.get(url, follow=True).status_code, 200, url)
        self.assertEqual(admin.get(f'/api/experiment-statistics?{times}').json()['results']['allExperimentCount'], 1)
        self.assertNotEqual(portal.get(f'/api/experiment-statistics?{times}').status_code, 200)

    def test_run(self):
        portal = Portal('alice1')
        run = self.make_run(portal, prefix="x; id")
        details = portal.get(f'/api/experiments/{run.experiment_id}/').json()
        details['description'] = 'edited'
        edit = portal.send('put', f'/api/experiments/{run.experiment_id}/', **details)
        self.assertEqual(edit.status_code, 200, edit.content)
        self.assertTrue(self.launch(portal, run))
        self.assertEqual((run.state, run.description), ('VALIDATED', 'edited'))
        self.assertIn("\n/opt/dreg.sh plus.bw 'x;' id\n", Job.objects.get().script)
        self.assertIn('#SBATCH --partition=GPU\n#SBATCH --nodes=1\n#SBATCH --ntasks=1\n#SBATCH --time=30\n'
                      '#SBATCH --gpus=1\n', Job.objects.get().script)

        self.assertFalse(self.launch(portal, run))
        self.assertNotEqual(portal.send('put', f'/api/experiments/{run.experiment_id}/', **details).status_code, 200)
        copy = portal.send('post', f'/api/experiments/{run.experiment_id}/clone/').json()['experimentId']
        self.assertEqual(Run.objects.get(experiment_id=copy).state, 'CREATED')
        portal.send('post', f'/api/experiments/{run.experiment_id}/cancel/')
        with mock.patch.object(jobs.Cluster, 'run', side_effect=jobs.ClusterUnavailable):
            jobs.process_jobs()
        run.refresh_from_db()
        self.assertEqual(run.state, 'CANCELED')

    def test_deactivated_account_stays_out(self):
        User.objects.create_superuser('root1', 'root@example.org', PASSWORD, first_name='R', last_name='T')
        root, alice = Portal('root1'), Portal('alice1')
        page = f"/djadmin/plugin_local_accounts/profile/{Profile.objects.get(user_id='alice1').pk}/change/"
        self.assertEqual(root.get(page).status_code, 200)
        root.post(page, {})  # every box unticked
        self.assertNotEqual(alice.get('/api/projects/').status_code, 200)
        self.assertFalse(Portal('alice1').signed_in)
        Client().post('/auth/resend-email-link/', {'username': 'alice1'})
        Client().get(re.search(r'/auth/verify-email/[^\s"<]+', mail.outbox[-1].body)[0])
        self.assertFalse(Portal('alice1').signed_in)
        root.post(page, {'is_active': 'on'})
        self.assertTrue(Portal('alice1').signed_in)

    def test_results(self):
        portal = Portal('alice1')
        run = self.make_run(portal)
        self.launch(portal, run)
        folder = Job.objects.get().folder
        os.mkdir(os.path.join(folder, 'results'))
        paths = [os.path.join(folder, 'results', name) for name in ('out.tar.gz', 'out.dREG.infp.bw')]
        for path in paths:
            with open(path, 'w') as f:
                f.write('0123456789')
        services.get('records').recordJob(
            run.experiment_id, 'COMPLETED', '7', '', {'peaks': paths[:1], 'tracks': paths[1:]})
        self.assertEqual(portal.get(f'/api/experiments/{run.experiment_id}/jobs/').json()[0]['jobId'], '7')
        output = portal.get(f'/api/experiments/{run.experiment_id}/').json()['experimentOutputs'][0]
        download = portal.get('/sdk/download-file/', {'data-product-uri': output['value']}, follow=True)
        self.assertEqual(b''.join(download.streaming_content), b'0123456789')

        view = portal.get('/api/html-output/', {
            'experiment-id': run.experiment_id, 'experiment-output-name': 'tracks',
            'provider-id': 'dreg-genome-browser'})
        address = re.search(r'datahub=([^&]+)', view.json()['output'])[1]
        tracks = Client().get(unquote(address)).json()  # the genome browser does not sign in
        self.assertEqual([track['name'] for track in tracks], ['plus.bw', 'out.dREG.infp.bw'])

    def test_deleted_files(self):
        portal = Portal('alice1')
        run = self.make_run(portal)
        self.launch(portal, run)
        output = os.path.join(Job.objects.get().folder, 'out.tar.gz')
        open(output, 'w').close()
        services.get('records').recordJob(run.experiment_id, 'COMPLETED', '7', '', {'peaks': [output]})
        details = portal.get(f'/api/experiments/{run.experiment_id}/').json()
        uris = [i['value'] for i in details['experimentInputs'] if i['name'] == 'plus']
        uris += [o['value'] for o in details['experimentOutputs'] if o['name'] == 'peaks']
        for uri in uris:
            self.assertEqual(portal.delete(f'/api/delete-file?data-product-uri={uri}').status_code, 204)
            self.assertEqual(self._status(Portal('mallory').get, f'/api/data-products/?product-uri={uri}'), 404)
        self.assertEqual(portal.get(f'/api/full-experiments/{run.experiment_id}/').status_code, 200)
        copy = portal.send('post', f'/api/experiments/{run.experiment_id}/clone/')
        self.assertEqual(copy.status_code, 200, copy.content)
        self.assertFalse(self.launch(portal, Run.objects.get(experiment_id=copy.json()['experimentId'])))

    def test_other_users_are_refused(self):
        portal, other = Portal('alice1'), Portal('mallory')
        run = self.make_run(portal)
        self.launch(portal, run)
        run_id = run.experiment_id
        inputs = portal.get(f'/api/experiments/{run_id}/').json()['experimentInputs']
        uri = next(i['value'] for i in inputs if i['name'] == 'plus')
        for url in (f'/api/experiments/{run_id}/', f'/api/full-experiments/{run_id}/',
                    f'/api/experiment-storage/{run_id}/', f'/api/shared-entities/{run_id}/',
                    f'/sdk/download-file/?data-product-uri={uri}', f'/api/data-products/?product-uri={uri}',
                    '/api/iam-user-profiles/'):
            with self.subTest(url):
                self.assertIn(self._status(other.get, url), (403, 404))
        self.assertEqual(portal.get(f'/api/data-products/?product-uri={uri}').status_code, 200)
        self._status(other.send, 'post', f'/api/experiments/{run_id}/cancel/')
        self._status(other.send, 'post', f'/api/experiments/{run_id}/clone/')
        run.refresh_from_db()
        self.assertEqual((run.state, Run.objects.count()), ('VALIDATED', 1))
        self.assertEqual(other.get('/api/experiment-search/').json()['results'], [])
        self.assertIn(self._status(other.send, 'delete', '/api/application-deployments/dep/'), (403, 404))
        self.assertTrue(Entry.objects.filter(entry_id='dep').exists())
        # A run cannot use another user's file or folder
        own = self.make_run(other)
        details = other.get(f'/api/experiments/{own.experiment_id}/').json()
        next(i for i in details['experimentInputs'] if i['name'] == 'plus')['value'] = uri
        self.assertEqual(other.send('put', f'/api/experiments/{own.experiment_id}/', **details).status_code, 404)
        details = other.get(f'/api/experiments/{own.experiment_id}/').json()
        details['userConfigurationData']['experimentDataDir'] = Job.objects.get().folder
        self.assertEqual(other.send('put', f'/api/experiments/{own.experiment_id}/', **details).status_code, 400)

    def _status(self, call, *arguments):
        try:
            return call(*arguments, follow=True).status_code if call.__name__ == 'get' else call(*arguments).status_code
        except AuthorizationException:
            return 403

    def test_administrator_changes_applications(self):
        admin = Portal('admin1')
        module = admin.send('post', '/api/applications/', appModuleName='New', appModuleDescription='d')
        self.assertEqual(module.status_code, 201, module.content)
        interface = admin.get('/api/application-interfaces/app/').json()
        interface['applicationName'] = 'Renamed'
        self.assertEqual(admin.send('put', '/api/application-interfaces/app/', **interface).status_code, 200)
        saved = admin.get('/api/application-interfaces/app/').json()
        self.assertEqual([i['name'] for i in saved['applicationInputs']], ['minus', 'plus', 'Output prefix'])
        deployment = admin.get('/api/application-deployments/dep/').json()
        deployment['executablePath'] = '/opt/new.sh'
        self.assertEqual(admin.send('put', '/api/application-deployments/dep/', **deployment).status_code, 200)
        self.assertEqual(Entry.objects.get(entry_id='dep').data['executablePath'], '/opt/new.sh')

    def test_groups(self):
        portal, mallory = Portal('alice1'), 'mallory@dreg'
        group = portal.send('post', '/api/groups/', name='Lab', description='', members=['alice1@dreg', mallory],
                            admins=[]).json()
        self.assertEqual(sorted(group['members']), ['alice1@dreg', mallory])
        self.assertIn('Lab', Portal('mallory').get('/api/groups/').content.decode())
        for name in ('admin users', 'Admin Users ', 'ADMIN USERS'):
            reply = Portal('mallory').send('post', '/api/groups/', name=name, description='', members=[mallory],
                                           admins=[])
            self.assertEqual(reply.status_code, 403, name)
        attack = dict(group, admins=[mallory])
        self._status(Portal('mallory').send, 'put', f"/api/groups/{group['id']}/")
        self.assertFalse(Membership.objects.filter(role='ADMIN').exists())
        self.assertEqual(portal.send('put', f"/api/groups/{group['id']}/", **attack).status_code, 200)
        self.assertTrue(Membership.objects.filter(role='ADMIN', user_id=mallory).exists())
        self.assertFalse(accounts._has_role('mallory', accounts.ADMINS, 'is_superuser'))
