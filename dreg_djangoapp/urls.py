from django.urls import path

from . import views

app_name = 'dreg_djangoapp'
urlpatterns = [
    path('tracks/<str:folder>/', views.browser_tracks, name='tracks'),
    path('file/<str:folder>/<str:name>', views.track_file, name='track-file'),
]
