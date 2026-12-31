"""Accounts and groups from the portal's own database, in place of Airavata's profile service and Keycloak.

The classes have the calls the portal makes, with Airavata's names and arguments;
any other call fails. The signed-in user comes from the token.
"""
import os
import uuid

from airavata.api.error.ttypes import AuthorizationException
from airavata.model.group.ttypes import GroupModel
from airavata.model.user.ttypes import Status, UserProfile
from airavata_django_portal_sdk import services
from django.conf import settings
from django.contrib.auth import get_user_model
from django.contrib.auth.hashers import make_password
from django.db import transaction
from django.db.models import Q

from .auth import copy_to_portal, now_ms
from .models import Group, Membership, Profile

ADMINS, READ_ONLY_ADMINS, EVERYONE = 'Admin Users', 'Read Only Admin Users', 'Gateway Users'
SYSTEM_GROUPS = (ADMINS, READ_ONLY_ADMINS, EVERYONE)


def user(token):
    username = token.claimsMap.get('userName')
    if not username:
        raise AuthorizationException('Not signed in')
    return username


def internal_id(username):
    return '{}@{}'.format(username, settings.GATEWAY_ID)


def _has_role(username, group_name, flag):
    if Profile.objects.filter(user_id=username, **{flag: True}).exists():
        return True
    # Compare here: the database takes "admin users" for "Admin Users"
    return group_name in Membership.objects.filter(
        group__gateway_id=settings.GATEWAY_ID, user_id=internal_id(username)).values_list('group__name', flat=True)


def is_reserved(group_name):
    return group_name.strip().casefold() in [name.casefold() for name in SYSTEM_GROUPS]


def is_admin(token):
    return _has_role(user(token), ADMINS, 'is_superuser')


def can_view_all(token):
    return is_admin(token) or _has_role(user(token), READ_ONLY_ADMINS, 'is_staff')


def require(allowed, message='You are not allowed to do this'):
    if not allowed:
        raise AuthorizationException(message)


def page(rows, limit, offset):
    return list(rows[offset:offset + limit] if limit > 0 else rows[offset:])


def _profile(row):
    created = int(row.creation_time) if (row.creation_time or '').isdigit() else now_ms()
    return UserProfile(
        userModelVersion='1', airavataInternalUserId=internal_id(row.user_id), userId=row.user_id,
        gatewayId=row.gateway_id, emails=[row.email], firstName=row.first_name, lastName=row.last_name,
        creationTime=created, lastAccessTime=created, validUntil=row.valid_until,
        State=Status.ACTIVE if row.is_active else Status.PENDING_CONFIRMATION)


def _group(row):
    members = {m.user_id: m.role for m in row.memberships.all()}
    return GroupModel(id=row.group_id, name=row.name, ownerId=row.owner_id, description=row.description,
                      members=sorted({row.owner_id, *members} - {''}),
                      admins=sorted(u for u, role in members.items() if role == 'ADMIN'))


class Groups(services.Groups):

    def _visible(self, token):
        if can_view_all(token):
            return Group.objects.all()
        name = internal_id(user(token))
        return Group.objects.filter(
            Q(name=EVERYONE) | Q(owner_id=name) | Q(memberships__user_id=name)).distinct()

    def _managed(self, token, group_id):
        group = self._visible(token).get(group_id=group_id)
        name = internal_id(user(token))
        require(group.name != EVERYONE and (
            group.owner_id == name or is_admin(token)
            or group.memberships.filter(user_id=name, role='ADMIN').exists()))
        return group

    def getGroups(self, authzToken):
        return [_group(row) for row in self._visible(authzToken).prefetch_related('memberships')]

    def getGroup(self, authzToken, groupId):
        return _group(self._visible(authzToken).get(group_id=groupId))

    def getAllGroupsUserBelongs(self, authzToken, userName):
        username = userName.rsplit('@', 1)[0]
        require(username == user(authzToken) or can_view_all(authzToken))
        profile = Profile.objects.filter(user_id=username).first()
        names = [EVERYONE]
        if profile and profile.is_superuser:
            names.append(ADMINS)
        elif profile and profile.is_staff:
            names.append(READ_ONLY_ADMINS)
        return [_group(row) for row in Group.objects.filter(
            Q(name__in=names) | Q(owner_id=userName) | Q(memberships__user_id=userName)
        ).distinct().prefetch_related('memberships')]

    def hasAdminAccess(self, authzToken, groupId, adminId):
        group = Group.objects.get(group_id=groupId)
        if group.name != EVERYONE and is_admin(authzToken) and adminId == internal_id(user(authzToken)):
            return True
        return group.memberships.filter(user_id=adminId, role='ADMIN').exists()

    @transaction.atomic
    def createGroup(self, authzToken, groupModel):
        require(not is_reserved(groupModel.name), 'This group name is reserved')
        group = Group.objects.create(
            group_id=str(uuid.uuid4()), name=groupModel.name, description=groupModel.description or '',
            owner_id=internal_id(user(authzToken)))
        self._set_role(group, {*(groupModel.members or []), group.owner_id}, 'MEMBER')
        self._set_role(group, groupModel.admins or [], 'ADMIN')
        return group.group_id

    def updateGroup(self, authzToken, groupModel):
        group = self._managed(authzToken, groupModel.id)
        if group.name not in SYSTEM_GROUPS:
            require(not is_reserved(groupModel.name), 'This group name is reserved')
            group.name = groupModel.name
        group.description = groupModel.description or ''
        group.save()

    def deleteGroup(self, authzToken, groupId, ownerId):
        group = self._managed(authzToken, groupId)
        require(group.name not in SYSTEM_GROUPS
                and (group.owner_id == internal_id(user(authzToken)) or is_admin(authzToken)))
        group.delete()

    def _set_role(self, group, user_ids, role):
        for user_id in user_ids:
            require(Profile.objects.filter(user_id=user_id.rsplit('@', 1)[0]).exists(),
                    'There is no user {}'.format(user_id))
            group.memberships.update_or_create(user_id=user_id, defaults={'role': role})

    def addUsersToGroup(self, authzToken, userIds, groupId):
        self._set_role(self._managed(authzToken, groupId), userIds, 'MEMBER')

    def removeUsersFromGroup(self, authzToken, userIds, groupId):
        group = self._managed(authzToken, groupId)
        require(group.owner_id not in userIds)
        group.memberships.filter(user_id__in=userIds).delete()
        flag = {ADMINS: 'is_superuser', READ_ONLY_ADMINS: 'is_staff'}.get(group.name)
        if flag:  # it gives the same rights as the group
            for profile in Profile.objects.filter(user_id__in=[u.rsplit('@', 1)[0] for u in userIds]):
                setattr(profile, flag, False)
                profile.save()
                copy_to_portal(profile)

    def addGroupAdmins(self, authzToken, groupId, adminIds):
        self._set_role(self._managed(authzToken, groupId), adminIds, 'ADMIN')

    def removeGroupAdmins(self, authzToken, groupId, adminIds):
        self._managed(authzToken, groupId).memberships.filter(user_id__in=adminIds).update(role='MEMBER')


class Profiles(services.Profiles):

    def doesUserExist(self, authzToken, userId, gatewayId):
        user(authzToken)
        return Profile.objects.filter(user_id=userId).exists()

    def initializeUserProfile(self, authzToken):
        """Nothing to do: ProfileBackend makes the profile at sign-in."""

    def getUserProfileById(self, authzToken, userId, gatewayId):
        user(authzToken)
        return _profile(Profile.objects.get(user_id=userId))

    def getAllUserProfilesInGateway(self, authzToken, gatewayId, offset, limit):
        """Every signed-in user may see the directory, to choose members of a group."""
        user(authzToken)
        return [_profile(row) for row in page(
            Profile.objects.filter(is_active=True).order_by('user_id'), limit, offset)]

    def updateUserProfile(self, authzToken, userProfile):
        require(userProfile.userId == user(authzToken))
        profile = Profile.objects.get(user_id=userProfile.userId)
        profile.first_name, profile.last_name = userProfile.firstName, userProfile.lastName
        profile.email = userProfile.emails[0]
        profile.save()


class Accounts(services.Accounts):
    """Accounts. The portal calls this for itself, after its own checks, never for a user."""

    def _profiles(self, token):
        require('userName' not in token.claimsMap)
        return Profile.objects.all()

    def _has_files(self, username):
        return os.path.exists(os.path.join(settings.GATEWAY_DATA_STORE_DIR, username))

    def isUsernameAvailable(self, authzToken, username):
        # A folder without an account holds somebody's older files
        return not (self._has_files(username) or self._profiles(authzToken).filter(user_id=username).exists()
                    or get_user_model().objects.filter(username=username).exists())

    def registerUser(self, authzToken, username, emailAddress, firstName, lastName, newPassword):
        require(self.isUsernameAvailable(authzToken, username))
        Profile.objects.create(
            username=username, user_id=username, airavata_internal_user_id=internal_id(username),
            email=emailAddress, first_name=firstName, last_name=lastName, password=make_password(newPassword),
            creation_time=str(now_ms()), is_active=False)
        return True

    def isUserExist(self, authzToken, username):
        return self._profiles(authzToken).filter(user_id=username).exists()

    def isUserEnabled(self, authzToken, username):
        return self._profiles(authzToken).filter(user_id=username, is_active=True).exists()

    def enableUser(self, authzToken, username):
        accounts = self._profiles(authzToken).filter(user_id=username)
        # The portal also calls this for anyone who confirms their address
        require(not accounts.filter(state=Status.SUSPENDED).exists(), 'Activate this account in /djadmin')
        return bool(accounts.update(is_active=True))

    def deleteUser(self, authzToken, username):
        """Only an account nobody has used; others own runs and files."""
        unused = self._profiles(authzToken).filter(user_id=username, is_active=False)
        require(unused.exists() and not self._has_files(username), 'Only an account that was never used can be deleted')
        unused.delete()
        get_user_model().objects.filter(username=username).delete()  # made by an early attempt to sign in
        return True

    def getUser(self, authzToken, username):
        return _profile(self._profiles(authzToken).get(user_id=username))

    def getUsers(self, authzToken, offset, limit, search):
        rows = self._profiles(authzToken).order_by('user_id')
        if search:
            rows = rows.filter(Q(user_id__icontains=search) | Q(email__icontains=search)
                               | Q(first_name__icontains=search) | Q(last_name__icontains=search))
        return [_profile(row) for row in page(rows, limit, offset)]

    def resetUserPassword(self, authzToken, username, newPassword):
        profile = self._profiles(authzToken).get(user_id=username)
        profile.password = make_password(newPassword)
        profile.save()
        copy_to_portal(profile)
        return True
