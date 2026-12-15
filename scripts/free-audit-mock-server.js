const http = require('http');

const port = 8091;
const host = '127.0.0.1';
const requests = new Map();
const origins = new Set([
  'http://localhost:8000',
  'http://127.0.0.1:8000'
]);

function send(res, status, body, origin) {
  if (origin) res.setHeader('Access-Control-Allow-Origin', origin);
  res.setHeader('Content-Type', 'application/json; charset=utf-8');
  res.setHeader('Vary', 'Origin');
  res.statusCode = status;
  res.end(JSON.stringify(body));
}

const server = http.createServer((req, res) => {
  const origin = req.headers.origin || '';
  res.setHeader('X-Content-Type-Options', 'nosniff');
  res.setHeader('Cache-Control', 'no-store');

  if (req.method === 'OPTIONS') {
    if (origins.has(origin)) {
      res.setHeader('Access-Control-Allow-Origin', origin);
      res.setHeader('Access-Control-Allow-Methods', 'POST, OPTIONS');
      res.setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept');
      res.statusCode = 204;
      res.end();
    } else {
      send(res, 403, { error: 'origin_not_allowed' }, origin);
    }
    return;
  }

  if (req.url !== '/free-audit.php') {
    send(res, 404, { error: 'not_found' }, origins.has(origin) ? origin : '');
    return;
  }
  if (req.method !== 'POST') {
    send(res, 405, { error: 'method_not_allowed' }, origins.has(origin) ? origin : '');
    return;
  }
  if (!origins.has(origin)) {
    send(res, 403, { error: 'origin_not_allowed' }, '');
    return;
  }

  let raw = '';
  req.setEncoding('utf8');
  req.on('data', chunk => {
    raw += chunk;
    if (raw.length > 65536) {
      send(res, 413, { error: 'payload_too_large' }, origin);
      req.destroy();
    }
  });
  req.on('end', () => {
    let payload;
    try {
      payload = JSON.parse(raw);
    } catch (error) {
      send(res, 400, { error: 'malformed_json' }, origin);
      return;
    }

    const requestId = payload.request_id;
    const language = payload.language;
    const sourcePage = payload.source_page;
    const email = payload.email;
    if (typeof requestId !== 'string' || !/^FA-[A-Za-z0-9_-]{20,80}$/.test(requestId)) {
      send(res, 400, { error: 'invalid_request_id' }, origin);
      return;
    }
    if (!['es', 'en'].includes(language)) {
      send(res, 400, { error: 'invalid_language' }, origin);
      return;
    }
    if (sourcePage !== (language === 'es' ? 'free-ai-audit.html' : 'free-ai-audit-en.html')) {
      send(res, 400, { error: 'invalid_source_page' }, origin);
      return;
    }
    if (typeof email !== 'string' || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      send(res, 400, { error: 'invalid_email' }, origin);
      return;
    }
    if (!payload.answers || typeof payload.answers.task !== 'string' || !payload.answers.task.trim() ||
        typeof payload.answers.workflow !== 'string' || !payload.answers.workflow.trim()) {
      send(res, 400, { error: 'missing_required_fields' }, origin);
      return;
    }

    if (requests.has(requestId)) {
      const existing = requests.get(requestId);
      send(res, 409, {
        status: existing,
        retry_allowed: existing === 'confirmed_failed',
        request_id: requestId,
        error: 'duplicate_no_resend'
      }, origin);
      return;
    }

    const requestedStatus = req.headers['x-free-audit-test-status'] || 'accepted';
    const status = ['accepted', 'confirmed_failed', 'uncertain'].includes(requestedStatus)
      ? requestedStatus
      : 'confirmed_failed';
    requests.set(requestId, status);

    if (status === 'accepted') {
      send(res, 200, { status: 'accepted', retry_allowed: false, request_id: requestId }, origin);
    } else if (status === 'confirmed_failed') {
      send(res, 502, { status: 'confirmed_failed', retry_allowed: true, request_id: requestId }, origin);
    } else {
      send(res, 502, { status: 'uncertain', retry_allowed: false, request_id: requestId }, origin);
    }
  });
});

server.listen(port, host, () => {
  console.log(`Free-audit mock endpoint: http://${host}:${port}/free-audit.php`);
});
