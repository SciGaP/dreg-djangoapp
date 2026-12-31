"""Hands each request to the portal's own process, which runs a newer Python than Apache's module."""
import http.client
import socket

SOCKET = '/var/www/portals/dreg-portal/portal.sock'
PER_CONNECTION = {'connection', 'keep-alive', 'transfer-encoding'}


class Portal(http.client.HTTPConnection):
    def connect(self):
        self.sock = socket.socket(socket.AF_UNIX)
        self.sock.settimeout(300)
        self.sock.connect(SOCKET)


def application(environ, start_response):
    headers = {k[5:].replace('_', '-'): v for k, v in environ.items() if k.startswith('HTTP_')}
    headers.pop('CONNECTION', None)
    headers['X-FORWARDED-PROTO'] = environ['wsgi.url_scheme']
    headers['Content-Type'] = environ.get('CONTENT_TYPE', '')
    length = environ.get('CONTENT_LENGTH') or '0'
    headers['Content-Length'] = length
    portal = Portal('localhost')
    try:
        portal.request(environ['REQUEST_METHOD'], environ['REQUEST_URI'],
                       environ['wsgi.input'] if length != '0' else None, headers)
        response = portal.getresponse()
    except OSError:
        start_response('503 Service Unavailable', [('Content-Type', 'text/plain'), ('Retry-After', '60')])
        return [b'The portal is starting. Please try again in a minute.']
    start_response('%d %s' % (response.status, response.reason),
                   [(k, v) for k, v in response.getheaders() if k.lower() not in PER_CONNECTION])
    return iter(lambda: response.read(65536), b'')
