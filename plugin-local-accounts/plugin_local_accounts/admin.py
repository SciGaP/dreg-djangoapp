from airavata.model.user.ttypes import Status
from django.contrib import admin

from .auth import copy_to_portal
from .models import Profile


@admin.register(Profile)
class ProfileAdmin(admin.ModelAdmin):
    """Deactivate accounts and give rights here: the portal's own user record is only a copy."""
    fields = ('is_active', 'is_staff', 'is_superuser')
    list_display = ('user_id', 'email', *fields)
    search_fields = ('user_id', 'email')

    def has_add_permission(self, request):
        return False

    def has_delete_permission(self, request, obj=None):
        return False

    def save_model(self, request, obj, form, change):
        if 'is_active' in form.changed_data:
            obj.state = Status.ACTIVE if obj.is_active else Status.SUSPENDED
        super().save_model(request, obj, form, change)
        copy_to_portal(obj)
