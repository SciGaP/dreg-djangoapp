from django.conf import settings
from django.db import migrations

GROUPS = {'admin-users': 'Admin Users', 'read-only-admin-users': 'Read Only Admin Users',
          'gateway-users': 'Gateway Users'}


def add_missing(apps, schema_editor):
    groups = apps.get_model('plugin_local_accounts', 'Group').objects.filter(gateway_id=settings.GATEWAY_ID)
    present = set(groups.values_list('name', flat=True))
    for group_id, name in GROUPS.items():
        if name not in present:
            groups.create(gateway_id=settings.GATEWAY_ID, group_id=group_id, name=name)


def fill_empty(apps, schema_editor):
    """In the older portal's tables these can be NULL: accounts without a password, for one."""
    for model, fields in (('Profile', ('password', 'phone')), ('Group', ('description',))):
        rows = apps.get_model('plugin_local_accounts', model).objects
        for field in fields:
            rows.filter(**{field: None}).update(**{field: ''})


class Migration(migrations.Migration):

    dependencies = [('plugin_local_accounts', '0001_initial')]

    operations = [migrations.RunPython(fill_empty, migrations.RunPython.noop),
                  migrations.RunPython(add_missing, migrations.RunPython.noop)]
