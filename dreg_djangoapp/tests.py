import os
import tempfile

from django.core import signing
from django.test import TestCase
from django.urls import reverse

from .views import SALT


class TrackTests(TestCase):

    def setUp(self):
        self.folder = self.enterContext(tempfile.TemporaryDirectory())
        os.mkdir(os.path.join(self.folder, 'results'))
        for name in ('plus.bw', 'results/peaks.bw', 'results/secret.txt'):
            with open(os.path.join(self.folder, name), 'w') as f:
                f.write('0123456789')
        self.key = signing.dumps(self.folder, salt=SALT)

    def test_parts_of_a_file(self):
        tracks = self.client.get(reverse('dreg_djangoapp:tracks', args=[self.key])).json()
        self.assertEqual([track['name'] for track in tracks], ['plus.bw', 'peaks.bw'])
        for wanted, status, content in (('bytes=2-4', 206, b'234'), ('bytes=8-', 206, b'89'),
                                        ('bytes=8-99', 206, b'89'), ('bytes=10-', 416, b''),
                                        ('', 200, b'0123456789')):
            response = self.client.get(tracks[1]['url'], headers={'Range': wanted})
            self.assertEqual((response.status_code, response.getvalue()), (status, content), wanted)

    def test_only_tracks_of_a_signed_folder(self):
        for key, name in ((self.key, 'secret.txt'), (signing.dumps(self.folder), 'plus.bw'), ('tmp', 'plus.bw')):
            self.assertEqual(self.client.get(f'/dreg/file/{key}/{name}').status_code, 404, (key, name))
