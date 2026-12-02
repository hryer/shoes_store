// Tiny reverse proxy that behaves like the production edge (Caddy handle_path):
// it serves the app under PREFIX and strips the prefix before forwarding.
//   TARGET=http://127.0.0.1:8080 PREFIX=/demo/shoes_store PORT=8081 node prefix-proxy.mjs
// Run the app container with BASE_PATH=$PREFIX, then the suite with
// BASE_URL=http://127.0.0.1:$PORT$PREFIX/
import http from 'node:http';

const target = new URL(process.env.TARGET || 'http://127.0.0.1:8080');
const prefix = (process.env.PREFIX || '/demo/shoes_store').replace(/\/$/, '');
const port = Number(process.env.PORT || 8081);

http.createServer((req, res) => {
  if (req.url !== prefix && !req.url.startsWith(prefix + '/')) {
    res.writeHead(404, { 'content-type': 'text/plain' });
    res.end('outside of the app prefix');
    return;
  }
  const path = req.url.slice(prefix.length) || '/';
  const upstream = http.request({
    hostname: target.hostname, port: target.port, method: req.method, path,
    headers: { ...req.headers, host: target.host, 'x-forwarded-prefix': prefix },
  }, (up) => { res.writeHead(up.statusCode, up.headers); up.pipe(res); });
  upstream.on('error', (e) => { res.writeHead(502); res.end(String(e)); });
  req.pipe(upstream);
}).listen(port, '127.0.0.1', () => console.log(`prefix proxy on http://127.0.0.1:${port}${prefix}/ -> ${target.href}`));
