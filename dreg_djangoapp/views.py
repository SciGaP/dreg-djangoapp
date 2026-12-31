"""Hands a run's tracks to the WashU genome browser.

The genome browser reads them without signing in. Their address holds the
run's folder, signed by the portal, and only the files that TRACKS names are served.
"""
import glob
import os
import re

from django.core import signing
from django.http import (
    FileResponse,
    Http404,
    HttpResponse,
    JsonResponse,
    StreamingHttpResponse
)
from django.urls import reverse

SALT = 'dreg_djangoapp'  # keeps the portal's other signed values out

# (file patterns in the run's folder, how the genome browser draws the files)
TRACKS = [
    (['*.bw', '*.bigwig'], {'summarymethod': 'max', 'colorpositive': '#C5000B', 'colornegative': '#0084D1',
                            'height': 100}),
    (['results/*.bw', 'ARCHIVE/*.bw'], {'summarymethod': 'max', 'colorpositive': '#B30086',
                                        'colornegative': '#0000e5', 'backgroundcolor': '#ffffe5', 'height': 40}),
]


def _tracks(folder):
    """{file name: (path, how to draw it)}"""
    try:
        directory = glob.escape(signing.loads(folder, salt=SALT))
    except signing.BadSignature:
        raise Http404()
    return {os.path.basename(path): (path, style) for patterns, style in TRACKS for pattern in patterns
            for path in sorted(glob.glob(os.path.join(directory, pattern)))}


def _for_genome_browser(response):
    """It runs in the user's web browser, from another site."""
    response['Access-Control-Allow-Origin'] = '*'
    response['Access-Control-Allow-Headers'] = 'Range'
    response['Access-Control-Expose-Headers'] = 'Content-Range, Content-Length'
    return response


def browser_tracks(request, folder):
    return _for_genome_browser(JsonResponse([
        {'type': 'bigwig', 'name': name, 'mode': 'show', **style, 'url': request.build_absolute_uri(
            reverse('dreg_djangoapp:track-file', args=[folder, name]))}
        for name, (_, style) in _tracks(folder).items()], safe=False))


def track_file(request, folder, name):
    tracks = _tracks(folder)
    if name not in tracks:
        raise Http404()
    if request.method == 'OPTIONS':
        return _for_genome_browser(HttpResponse())
    path = tracks[name][0]
    size = os.path.getsize(path)
    wanted = re.fullmatch(r'bytes=(\d+)-(\d*)', request.headers.get('Range', ''))
    if not wanted:
        response = FileResponse(open(path, 'rb'), content_type='application/octet-stream')
    else:
        start, end = int(wanted[1]), min(int(wanted[2] or size), size - 1)
        if start > end:
            return _for_genome_browser(HttpResponse(status=416, headers={'Content-Range': f'bytes */{size}'}))
        response = StreamingHttpResponse(_read(path, start, end + 1 - start), status=206,
                                         content_type='application/octet-stream')
        response['Content-Range'] = f'bytes {start}-{end}/{size}'
        response['Content-Length'] = end + 1 - start
    response['Accept-Ranges'] = 'bytes'
    return _for_genome_browser(response)


def _read(path, start, length):
    with open(path, 'rb') as f:
        f.seek(start)
        while length > 0 and (block := f.read(min(length, 1 << 20))):
            length -= len(block)
            yield block
