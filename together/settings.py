"""Run in a checkout of the portal: python -m django test together --settings=together.settings"""
from tests.settings import *  # noqa

GATEWAY_ID = 'dreg'
PORTAL_ADMINS = [('Admin', 'admin@example.org')]
PORTAL_SERVICES = {
    'accounts': 'plugin_local_accounts.clients.Accounts',
    'groups': 'plugin_local_accounts.clients.Groups',
    'profiles': 'plugin_local_accounts.clients.Profiles',
    'records': 'airavata_django_portal_sdk.plugin_local_records.records.Records',
    'jobsub': 'airavata_django_portal_sdk.plugin_local_jobsub.jobs.Jobsub',
}
INSTALLED_APPS += [  # noqa: F405
    'plugin_local_accounts',
    'airavata_django_portal_sdk.plugin_local_records', 'airavata_django_portal_sdk.plugin_local_jobsub']
AUTHENTICATION_BACKENDS = ['plugin_local_accounts.auth.ProfileBackend']
KEYCLOAK_LOGOUT_URL = '/'
GATEWAY_DATA_STORE_RESOURCE_ID = 'local'
GATEWAY_GROUPS = {
    'adminsGroupId': 'admin-users',
    'readOnlyAdminsGroupId': 'read-only-admin-users',
    'defaultGatewayUsersGroupId': 'gateway-users',
}
SSH_JOB_SUBMISSION = {'SSH_KEY_PATH': '/dev/null'}
DATABASES = {'default': {'ENGINE': 'django.db.backends.sqlite3', 'NAME': ':memory:'}}
