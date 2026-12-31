from unittest import mock

from airavata.api.error.ttypes import AuthorizationException
from airavata.model.group.ttypes import GroupModel
from airavata.model.security.ttypes import AuthzToken
from django.contrib.admin import site
from django.contrib.auth import get_user_model
from django.test import TestCase, override_settings

from . import clients
from .auth import ProfileBackend
from .models import Group, Membership, Profile


@override_settings(GATEWAY_ID='gw', GATEWAY_DATA_STORE_DIR='/nonexistent')
class AccountTests(TestCase):

    def setUp(self):
        self.service, self.groups = AuthzToken(accessToken='', claimsMap={}), clients.Groups()
        self.alice = AuthzToken(accessToken='', claimsMap={'userName': 'alice1'})
        self.accounts = clients.Accounts()
        self.accounts.registerUser(self.service, 'alice1', 'alice@example.org', 'A', 'B', 'Testpass1!')
        self.admins = Group.objects.create(gateway_id='gw', group_id='admins', name='Admin Users')

    def test_account_life(self):
        self.assertFalse(self.accounts.isUsernameAvailable(self.service, 'alice1'))
        self.assertFalse(Profile.objects.get().is_active)
        self.accounts.enableUser(self.service, 'alice1')
        self.assertTrue(self.accounts.isUserEnabled(self.service, 'alice1'))

    def test_rights_before_the_email_is_confirmed(self):
        profile = Profile.objects.get()
        site._registry[Profile].save_model(None, profile, mock.Mock(changed_data=['is_staff']), True)
        self.assertTrue(self.accounts.enableUser(self.service, 'alice1'))

    def test_only_an_unused_account_is_deleted(self):
        self.accounts.enableUser(self.service, 'alice1')
        with self.assertRaises(AuthorizationException):
            self.accounts.deleteUser(self.service, 'alice1')
        Profile.objects.update(is_active=False)
        with mock.patch.object(self.accounts, '_has_files', return_value=True):
            with self.assertRaises(AuthorizationException):
                self.accounts.deleteUser(self.service, 'alice1')
        get_user_model().objects.create(username='alice1', is_active=False)
        self.assertTrue(self.accounts.deleteUser(self.service, 'alice1'))
        self.assertTrue(self.accounts.isUsernameAvailable(self.service, 'alice1'))
        self.assertFalse(Profile.objects.exists())

    def test_account_without_password_cannot_sign_in(self):
        self.accounts.enableUser(self.service, 'alice1')
        Profile.objects.update(password='')
        self.assertIsNone(ProfileBackend().authenticate(None, username='alice1', password=''))

    def test_users_cannot_manage_accounts(self):
        with self.assertRaises(AuthorizationException):
            self.accounts.resetUserPassword(self.alice, 'alice1', 'x')

    def test_lookalike_group_gives_no_rights(self):
        for name in ('admin users', ' Admin Users'):
            with self.assertRaises(AuthorizationException):
                self.groups.createGroup(self.alice, GroupModel(name=name, members=[]))
        lookalike = Group.objects.create(group_id='x', name='admin users', owner_id='alice1@gw')
        lookalike.memberships.create(user_id='alice1@gw')
        self.assertFalse(clients.is_admin(self.alice))

    def test_leaving_the_administrators_ends_the_rights(self):
        Profile.objects.update(is_superuser=True)
        self.admins.memberships.create(user_id='alice1@gw')
        self.assertTrue(self.groups.hasAdminAccess(self.alice, 'admins', 'alice1@gw'))
        self.groups.removeUsersFromGroup(self.alice, ['alice1@gw'], 'admins')
        self.assertFalse(clients.is_admin(self.alice))
        self.assertFalse(Membership.objects.exists())
        self.assertFalse(get_user_model().objects.get(username='alice1').is_superuser)
