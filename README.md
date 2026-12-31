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

# Run beside an older Apache

On a server whose Apache has an older Python than the portal needs, the portal runs as its own process and Apache hands
requests to it. One folder, here `/var/www/portals/dreg-portal`, holds `venv` (with `gunicorn`), `airavata-django-portal`
and `dreg-djangoapp`.

1. Copy `server/relay_wsgi.py` to the file that Apache's `WSGIScriptAlias /django` names. It needs only Python 3.6.
2. Build the portal's pages with `PORTAL_STATIC_PREFIX=/django/static`, set `STATIC_URL = '/django/static/'` and
   `STATIC_ROOT`, run `manage.py collectstatic`, and let Apache serve that folder as `/django/static/`.
3. Add to the crontab of the user that `WSGIDaemonProcess` names:

```
* * * * * /bin/bash /var/www/portals/dreg-portal/dreg-djangoapp/server/start.sh
* * * * * cd /var/www/portals/dreg-portal/airavata-django-portal && ../venv/bin/python manage.py process_jobs > ../process_jobs.log 2>&1
```

After an update, stop `gunicorn`; cron starts it again.

MariaDB 10.3 is older than Django 5.2 supports (10.5). Until it is upgraded, `settings_local.py` also needs:

```
from django.db.backends.mysql.base import DatabaseWrapper
from django.db.backends.mysql.features import DatabaseFeatures
DatabaseWrapper.check_database_version_supported = lambda self: None
DatabaseFeatures.can_return_columns_from_insert = False
DatabaseFeatures.can_return_rows_from_bulk_insert = False
```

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
