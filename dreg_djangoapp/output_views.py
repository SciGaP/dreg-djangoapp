from urllib.parse import urlencode

from airavata_django_portal_sdk import user_storage
from django.core import signing
from django.http import Http404
from django.template.loader import render_to_string
from django.templatetags.static import static
from django.urls import reverse

from .views import SALT


class DregGenomeBrowserViewProvider:
    display_type = 'html'
    name = 'dREG Genome Browser'

    def generate_data(self, request, experiment_output, experiment, output_file=None):
        folder = experiment.userConfigurationData.experimentDataDir
        # Refuses a run the user may not see
        if not folder or not user_storage.experiment_dir_exists(request, experiment.experimentId):
            raise Http404()
        key = signing.dumps(folder, salt=SALT)
        tracks = request.build_absolute_uri(reverse('dreg_djangoapp:tracks', args=[key]))
        return {
            'output': render_to_string('dreg_djangoapp/dreg_genome_browser.html', {
                'browser_url': 'https://epigenomegateway.wustl.edu/browser/?'
                               + urlencode({'datahub': tracks}) + '&genome='}),
            'js': static('dreg_djangoapp/genome_browser.js'),
        }
