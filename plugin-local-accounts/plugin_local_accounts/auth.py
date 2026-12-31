"""Sign-in with the accounts in the portal's own database."""
import time

from django.contrib.auth import get_user_model
from django.contrib.auth.backends import ModelBackend
from django.views.decorators.debug import sensitive_variables

from django_airavata.apps.auth.models import UserProfile

from .models import Profile

COPIED_FIELDS = ('first_name', 'last_name', 'email', 'password', 'is_active', 'is_superuser', 'is_staff')


def now_ms():
    return int(time.time() * 1000)


def copy_to_portal(profile):
    """Update the portal's own user record; a changed password ends its older sessions."""
    get_user_model().objects.update_or_create(
        username=profile.user_id, defaults={field: getattr(profile, field) for field in COPIED_FIELDS})


class ProfileBackend(ModelBackend):

    @sensitive_variables()
    def authenticate(self, request, username=None, password=None, **kwargs):
        if not username or password is None:
            return None  # the portal also asks to renew a Keycloak token here
        profile = Profile.objects.filter(user_id=username).first()
        if profile:
            username = profile.user_id
            copy_to_portal(profile)
        user = super().authenticate(request, username=username, password=password)
        if user is None:
            return None
        if profile and profile.password != user.password:  # Django has renewed the hash
            Profile.objects.filter(pk=profile.pk).update(password=user.password)
        if not profile:  # an account made with manage.py createsuperuser
            Profile.objects.create(username=user.username, user_id=user.username,
                                   **{field: getattr(user, field) for field in COPIED_FIELDS})
        UserProfile.objects.get_or_create(user=user, defaults={'username_initialized': True})
        # The portal wants a Keycloak token; the session cookie decides how long a sign-in lasts
        request.session['ACCESS_TOKEN'] = 'local'
        request.session['ACCESS_TOKEN_EXPIRES_AT'] = float(2**40)
        return user
