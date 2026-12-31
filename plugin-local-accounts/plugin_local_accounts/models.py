"""The portal's own accounts and groups.

The table names are those of the portal version that first kept them.
"""
from django.conf import settings
from django.db import models


def gateway_id():
    return settings.GATEWAY_ID


class GatewayManager(models.Manager):
    def get_queryset(self):
        return super().get_queryset().filter(gateway_id=settings.GATEWAY_ID)


class Profile(models.Model):
    """An account. The portal's auth_user is a copy of it, made at sign-in."""
    gateway_id = models.CharField(max_length=255, db_index=True, default=gateway_id)
    username = models.CharField(max_length=255, db_index=True)
    cached_at = models.DateTimeField(auto_now=True)
    user_id = models.CharField(max_length=255)
    airavata_internal_user_id = models.CharField(max_length=255, default='')
    first_name = models.CharField(max_length=255, default='')
    last_name = models.CharField(max_length=255, default='')
    creation_time = models.CharField(max_length=64, null=True)
    valid_until = models.BigIntegerField(default=0)
    state = models.IntegerField(default=0)
    email = models.EmailField(max_length=255, default='')
    phone = models.CharField(max_length=64, default='')
    password = models.CharField(max_length=128, default='')
    is_active = models.BooleanField(default=True)
    is_superuser = models.BooleanField(default=False)
    is_staff = models.BooleanField(default=False)
    objects = GatewayManager()

    class Meta:
        db_table = 'django_airavata_api_cacheduserprofile'
        unique_together = (('gateway_id', 'username', 'user_id'),)


class Group(models.Model):
    gateway_id = models.CharField(max_length=255, db_index=True, default=gateway_id)
    cached_at = models.DateTimeField(auto_now=True)
    group_id = models.CharField(max_length=255)
    name = models.CharField(max_length=255, default='')
    owner_id = models.CharField(max_length=255, default='')
    description = models.TextField(default='')
    admin = models.CharField(max_length=255, db_index=True, default='')
    objects = GatewayManager()

    class Meta:
        db_table = 'django_airavata_api_cachedgroup'
        unique_together = (('gateway_id', 'group_id'),)


class Membership(models.Model):
    group = models.ForeignKey(Group, models.CASCADE, related_name='memberships')
    user_id = models.CharField(max_length=255)  # username@gateway
    role = models.CharField(max_length=16, default='MEMBER')  # or ADMIN

    class Meta:
        db_table = 'django_airavata_api_cachedgroupmembership'
        unique_together = (('group', 'user_id'),)
