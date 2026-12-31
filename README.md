What the dREG science gateway adds to the
[Airavata Django Portal](https://github.com/apache/airavata-django-portal):

| Part | What it does |
|---|---|
| `dreg_djangoapp` | Shows a run's bigWig files in the WashU genome browser |
| `plugin-local-accounts` | Accounts, sign-in and groups in the portal's database, without Keycloak |

Runs, applications and jobs without Airavata come from two plugins of the
[portal SDK](https://github.com/apache/airavata-django-portal-sdk); its README describes them.

# Install

In the portal's virtual environment (Python 3.10 or newer):

```
pip install -e .
pip install -e plugin-local-accounts
```

In the portal's `settings_local.py`:

```
PORTAL_PLUGINS = [
    'plugin_local_accounts',
    # and plugin_local_records and plugin_local_jobsub from the portal SDK
]
PORTAL_SERVICES = {
    'accounts': 'plugin_local_accounts.clients.Accounts',
    'groups': 'plugin_local_accounts.clients.Groups',
    'profiles': 'plugin_local_accounts.clients.Profiles',
    # and records and jobsub from the portal SDK
}
AUTHENTICATION_BACKENDS = ['plugin_local_accounts.auth.ProfileBackend']
KEYCLOAK_LOGOUT_URL = '/'
GATEWAY_DATA_STORE_DIR = '/data/users'  # has a folder for each user; nobody can register a name that has one
GATEWAY_GROUPS = {
    'adminsGroupId': 'admin-users',
    'readOnlyAdminsGroupId': 'read-only-admin-users',
    'defaultGatewayUsersGroupId': 'gateway-users',
}
```

These are the IDs of the groups that `plugin-local-accounts` makes; for groups that existed before, use their IDs. Then

```
python manage.py migrate --fake-initial
```

which keeps the account tables that already exist.

The runs, projects and applications of dREG's own older portal come over once, while no run is in progress:

```
python manage.py import_old_records
```

An output of an application appears in the genome browser when it names `dreg-genome-browser` as its view.

# Administrators

Members of the group "Admin Users", and accounts made with `manage.py createsuperuser`, manage applications, groups and
users. "Read Only Admin Users" can look at them.

In `/djadmin`, deactivate accounts and give rights under "Profiles". The records under "Users" are copies, renewed at each
sign-in. Change passwords with the portal's own reset page.

# Test

With Python 3.11 or newer, in a checkout of the portal whose pages are built, with this folder in `PYTHONPATH`:

```
python -m django test dreg_djangoapp plugin_local_accounts together --settings=together.settings
```
