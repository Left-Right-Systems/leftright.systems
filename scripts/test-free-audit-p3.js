const http = require('http');
const crypto = require('crypto');
const { spawn } = require('child_process');
const path = require('path');

const endpoint = 'http://127.0.0.1:8091/free-audit.php';
let passed = 0;
let failed = 0;

function payload(language, requestId) {
  const spanish = language === 'es';
  return {
    request_id: requestId,
    language,
    source_page: spanish ? 'free-ai-audit.html' : 'free-ai-audit-en.html',
    email: 'person@example.com',
    answers: {
      task: spanish ? 'Atender reclamos' : 'Handle claims',
      priority: 'manual',
      priorityOther: '',
      workflow: spanish ? 'Buscar datos y derivar' : 'Search data and escalate',
      variability: 'rules',
      difficultCase: '',
      aiUse: 'no',
      aiTool: '',
      tools: 'CRM',
      approvals: '',
      evidence: {
        workflow: '',
        workflowSource: '',
        workflowStatus: 'not_provided',
        difficultCase: '',
        difficultCaseSource: '',
        difficultCaseStatus: 'not_provided'
      }

    },
    preliminaryResult: {
      finding: spanish ? 'Hallazgo de prueba' : 'Test finding',
      evidence: [],
      verify: spanish ? 'Verificar' : 'Verify',
      measurement: spanish ? 'Medir tiempo' : 'Measure time',
      approvalConstraint: spanish ? 'Identificar aprobaciones' : 'Identify approvals'
    }
  };
}

function requestId() {
  return 'FA-' + crypto.randomBytes(24).toString('hex');
}

function post(payload, testStatus) {
  return new Promise((resolve, reject) => {
    const body = JSON.stringify(payload);
    const request = http.request(endpoint, {
      method: 'POST',
      headers: {
        Origin: 'http://127.0.0.1:8000',
        'Content-Type': 'application/json',
        'Content-Length': Buffer.byteLength(body),
        'x-free-audit-test-status': testStatus
      }
    }, response => {
      let raw = '';
      response.setEncoding('utf8');
      response.on('data', chunk => raw += chunk);
      response.on('end', () => {
        let data;
        try { data = JSON.parse(raw); } catch (error) { data = { raw }; }
        resolve({ status: response.statusCode, data });
      });
    });
    request.on('error', reject);
    request.end(body);
  });
}

function assert(condition, message) {
  if (condition) {
    passed++;
  } else {
    failed++;
    console.error(`FAIL: ${message}`);
  }
}

(async () => {
  const mock = spawn(process.execPath, [path.join(__dirname, 'free-audit-mock-server.js')], {
    cwd: path.resolve(__dirname, '..'),
    stdio: ['ignore', 'pipe', 'pipe']
  });
  const ready = new Promise(resolve => {
    mock.stdout.on('data', chunk => {
      if (String(chunk).includes('Free-audit mock endpoint')) resolve();
    });
  });
  mock.stderr.on('data', chunk => process.stderr.write(chunk));
  await Promise.race([
    ready,
    new Promise((_, reject) => setTimeout(() => reject(new Error('Mock endpoint did not start')), 3000))
  ]);
  console.log('P3 mock endpoint started at ' + endpoint);
  try {
    const acceptedId = requestId();
    const accepted = await post(payload('es', acceptedId), 'accepted');
    assert(accepted.status === 200 && accepted.data.status === 'accepted', `Spanish accepted delivery (${accepted.status}: ${accepted.data.error || accepted.data.status || 'no status'})`);

    const duplicate = await post(payload('es', acceptedId), 'accepted');
    assert(duplicate.status === 409 && duplicate.data.error === 'duplicate_no_resend', 'Accepted retry is blocked');

    const failedId = requestId();
    const confirmed = await post(payload('en', failedId), 'confirmed_failed');
    assert(confirmed.status === 502 && confirmed.data.status === 'confirmed_failed' && confirmed.data.retry_allowed === true, 'Confirmed failure permits retry');

    const uncertainId = requestId();
    const uncertain = await post(payload('en', uncertainId), 'uncertain');
    assert(uncertain.status === 502 && uncertain.data.status === 'uncertain' && uncertain.data.retry_allowed === false, 'Uncertain outcome blocks blind resend');

    const invalid = await post(payload('es', 'short'), 'accepted');
    assert(invalid.status === 400 && invalid.data.error === 'invalid_request_id', 'Malformed request ID is rejected');
  } catch (error) {
    console.error(`FAIL: mock server unavailable: ${error.message}`);
    failed++;
  }

  console.log(`P3 mock tests: ${passed} passed, ${failed} failed`);
  mock.kill();
  process.exitCode = failed ? 1 : 0;
})();
