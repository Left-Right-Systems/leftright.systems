const fs = require('fs');
const path = require('path');
const crypto = require('crypto');
const { spawnSync } = require('child_process');

const root = path.resolve(__dirname, '..');
const failures = [];

function read(relativePath) {
  return fs.readFileSync(path.join(root, relativePath), 'utf8');
}

function hash(relativePath) {
  return crypto.createHash('sha256').update(fs.readFileSync(path.join(root, relativePath))).digest('hex');
}

function check(condition, message) {
  if (!condition) failures.push(message);
}

function checkOrder(html, needles, label) {
  let previous = -1;
  needles.forEach((needle, index) => {
    const position = html.indexOf(needle);
    check(position >= 0, `${label}: missing ${needle}`);
    check(position > previous, `${label}: ${needle} is out of order`);
    previous = position;
  });
}

const spanishRoot = 'free-ai-audit.html';
const spanishDocs = 'docs/free-ai-audit.html';
const englishRoot = 'free-ai-audit-en.html';
const englishDocs = 'docs/free-ai-audit-en.html';
const pages = [
  [spanishRoot, 'Spanish'],
  [englishRoot, 'English']
];

for (const [relativePath, label] of pages) {
  const html = read(relativePath);
  check(html.includes('<meta name="robots" content="noindex,nofollow,noarchive">'), `${label}: meta robots noindex directive missing`);
  check(html.includes('<meta name="googlebot" content="noindex,nofollow,noarchive">'), `${label}: googlebot noindex directive missing`);
  check(html.includes('assets/conversational-form/conversational-form.min.css'), `${label}: pinned CSS asset missing`);
  check(html.includes('assets/conversational-form/conversational-form.min.js'), `${label}: pinned JS asset missing`);
  check(html.includes('data-submission-endpoint=""'), `${label}: endpoint option missing`);
  check(html.includes('grid-template-columns:112px minmax(0,1fr)'), `${label}: criteria title rail not aligned`);
  check(html.includes('border-radius:2px'), `${label}: brand 2px radius missing`);
  check(!html.includes('border-radius:16px'), `${label}: oversized 16px shell radius remains`);
  check(html.includes('function buildMailto()'), `${label}: mailto builder missing`);
  check(html.includes('function buildSubmissionPayload'), `${label}: submission payload builder missing`);
  check(html.includes('mailto:info@leftright.systems'), `${label}: mailto recipient missing`);
  check(html.includes('fetch(endpoint'), `${label}: optional endpoint POST missing`);
  check(html.includes('sessionStorage') && html.includes('submissionRequestId'), `${label}: session request ID missing`);
  check(/request_id\s*:\s*submissionRequestId/.test(html), `${label}: request ID missing from submission payload`);
  check(html.includes("getSubmissionRequestId(true)") || html.includes('getSubmissionRequestId(true)'), `${label}: new-task request ID rotation missing`);
  check(html.includes('status === \'accepted\'') || html.includes('data.status===\'accepted\''), `${label}: accepted-only success handling missing`);
  check(html.includes('confirmed_failed'), `${label}: confirmed-failure handling missing`);
  check(html.includes('Uncertain outcome') || html.includes('Resultado incierto') || html.includes('uncertain'), `${label}: uncertain-outcome handling missing`);
  check(!html.includes('Abrir borrador de correo') && !html.includes('Open email draft'), `${label}: obsolete email-draft action is still present`);
  check(html.includes('Pregunta 7 de 7') || html.includes('Question 7 of 7'), `${label}: seven-step review progress missing`);
  check(html.includes('se enviará un email nuevo') || html.includes('a new email will be sent'), `${label}: automatic-send notice missing`);
  check(!html.includes('Pregunta 7a') && !html.includes('7b') && !html.includes('Question 7a') && !html.includes('7b'), `${label}: split tools/approval step remains`);
  check(html.includes('name="workflow_evidence"'), `${label}: workflow evidence input missing`);
  check(html.includes('name="workflow_evidence_source"'), `${label}: workflow evidence source missing`);
  check(html.includes('name="workflow_evidence_unresolved"'), `${label}: workflow unresolved indicator missing`);
  check(html.includes('name="workflow_evidence_unknown"'), `${label}: workflow unknown indicator missing`);
  check(html.includes('name="difficult_evidence"'), `${label}: difficult evidence input missing`);
  check(html.includes('name="difficult_evidence_source"'), `${label}: difficult evidence source missing`);
  check(html.includes('name="difficult_evidence_unresolved"'), `${label}: difficult unresolved indicator missing`);
  check(html.includes('name="difficult_evidence_unknown"'), `${label}: difficult unknown indicator missing`);

  for (const eventName of ['questionnaire_started', 'first_answer', 'workflow_answered', 'branch_selected', 'completion_reached', 'review_sent']) {
    check(html.includes(`'${eventName}'`) || html.includes(`"${eventName}"`), `${label}: instrumentation event ${eventName} missing`);
    const eventPattern = new RegExp(`trackEvent\\(\\s*['"]${eventName}['"][\\s\\S]*?\\);`, 'g');
    const eventCalls = [...html.matchAll(eventPattern)].map(match => match[0]);
    eventCalls.forEach(call => {
      for (const forbidden of ['state.task', 'state.flow', 'state.difficult', 'state.aiTool', 'state.tools', 'state.approvals', 'state.email', 'state.difficultEvidence', 'payload.answers']) {
        check(!call.includes(forbidden), `${label}: ${eventName} instrumentation may expose free-text answer data (${forbidden})`);
      }
    });
  }

  const inlineScripts = [];
  const scriptPattern = /<script([^>]*)>([\s\S]*?)<\/script>/gi;
  let scriptMatch;
  while ((scriptMatch = scriptPattern.exec(html)) !== null) {
    const attributes = scriptMatch[1];
    if (!/\ssrc\s*=/.test(attributes) && !/\btype\s*=\s*["']application\/ld\+json["']/i.test(attributes)) {
      inlineScripts.push(scriptMatch[2]);
    }
  }
  inlineScripts.forEach((script, index) => {
    try {
      new Function(script);
    } catch (error) {
      failures.push(`${label}: inline script ${index + 1} syntax error: ${error.message}`);
    }
  });
}

const spanish = read(spanishRoot);
const english = read(englishRoot);

checkOrder(spanish, [
  '¿Qué tarea querés mejorar?',
  '¿Qué te gustaría mejorar primero?',
  '¿Cómo resuelve hoy tu equipo un caso típico?',
  '¿Qué suele cambiar de un caso a otro?',
  '¿Ya usan IA en alguna parte de esta tarea?',
  '¿Qué herramientas usan y qué pasos necesitan aprobación?',
  '¿Querés que revisemos tu caso?'
], 'Spanish 7-step question order');

checkOrder(english, [
  'What task would you like to improve?',
  'What would you like to improve first?',
  'How does your team handle a typical case today?',
  'What usually changes from one case to the next?',
  'Do you already use AI for any part of this task?',
  'What tools do you use and which steps need approval?',
  'Would you like us to review your case?'
], 'English 7-step question order');

for (const [html, label] of [[spanish, 'Spanish'], [english, 'English']]) {
  check(/<input name="task" required>/.test(html), `${label}: fallback task field is not required`);
  check(html.includes('name="priority"') && html.includes('type="checkbox"'), `${label}: fallback priority must allow multiple choices`);
  check(html.includes('Array.isArray(state.priority)') || html.includes('Array.isArray(state.priority)'), `${label}: multi-select priority state missing`);
  check(/<textarea name="flow" required>/.test(html), `${label}: fallback workflow field is not required`);
  check(html.includes("fallbackEmail.required = selected?.value === 'yes'") || html.includes("fallbackEmail.required=selected?.value==='yes'"), `${label}: fallback reply email is not conditional on review consent`);

  check(html.includes("state.aiUse === 'yes'") || html.includes("state.aiUse==='yes'"), `${label}: AI tool branch definition missing`);
  check(html.includes("state.aiUse === 'no'") || html.includes("state.aiUse==='no'"), `${label}: no-AI branch definition missing`);
  check(html.includes("state.variability === 'unknown' ? 'difficult' : 'aiUse'") || html.includes("state.variability==='unknown'?'difficult':'aiUse'"), `${label}: difficult-case branch missing`);
  check(html.includes("['continue','Seguir con esta tarea']") || html.includes("['continue','Continue with this task']"), `${label}: continue branch missing`);
  check(html.includes("['otherTask','Revisar otra tarea']") || html.includes("['otherTask','Choose another task']"), `${label}: new-task branch missing`);
}

check(read(spanishRoot) === read(spanishDocs), 'Spanish root/docs copies differ');
check(read(englishRoot) === read(englishDocs), 'English root/docs copies differ');

const assetFiles = [
  'assets/conversational-form/conversational-form.min.css',
  'assets/conversational-form/conversational-form.min.js',
  'assets/conversational-form/LICENSE.md',
  'docs/assets/conversational-form/conversational-form.min.css',
  'docs/assets/conversational-form/conversational-form.min.js',
  'docs/assets/conversational-form/LICENSE.md'
];
for (const file of assetFiles) check(fs.existsSync(path.join(root, file)), `Missing asset: ${file}`);

const pairs = [
  ['assets/conversational-form/conversational-form.min.css', 'docs/assets/conversational-form/conversational-form.min.css'],
  ['assets/conversational-form/conversational-form.min.js', 'docs/assets/conversational-form/conversational-form.min.js'],
  ['assets/conversational-form/LICENSE.md', 'docs/assets/conversational-form/LICENSE.md']
];
pairs.forEach(([rootAsset, docsAsset]) => {
  check(hash(rootAsset) === hash(docsAsset), `Asset parity differs: ${rootAsset} / ${docsAsset}`);
});

check(!fs.existsSync(path.join(root, 'sitemap.xml')) && !fs.existsSync(path.join(root, 'docs/sitemap.xml')), 'A questionnaire page is unexpectedly exposed by a sitemap file');

const endpointPath = 'server/php/free-audit.php';
const endpoint = read(endpointPath);
check(endpoint.includes('REQUEST_METHOD'), 'P3 endpoint: method validation missing');
check(endpoint.includes('HTTP_ORIGIN'), 'P3 endpoint: Origin/CORS validation missing');
check(endpoint.includes('payload_too_large'), 'P3 endpoint: payload-size rejection missing');
check(endpoint.includes('invalid_request_id'), 'P3 endpoint: request ID validation missing');
check(endpoint.includes('invalid_language'), 'P3 endpoint: language validation missing');
check(endpoint.includes('invalid_email'), 'P3 endpoint: email validation missing');
check(endpoint.includes('invalid_answer_fields'), 'P3 endpoint: allowed-answer field validation missing');
check(endpoint.includes("status' => 'accepted"), 'P3 endpoint: accepted status missing');
check(endpoint.includes("status' => 'confirmed_failed"), 'P3 endpoint: confirmed-failure status missing');
check(endpoint.includes("status' => 'uncertain"), 'P3 endpoint: uncertain status missing');
check(endpoint.includes('freeAuditSendSmtp'), 'P3 endpoint: native SMTP adapter missing');
check(endpoint.includes('AUTH LOGIN'), 'P3 endpoint: authenticated SMTP missing');
check(endpoint.includes('STARTTLS'), 'P3 endpoint: STARTTLS support missing');
check(endpoint.includes('delivery.log.jsonl'), 'P3 endpoint: private delivery log missing');
check(endpoint.includes('duplicates.log.jsonl'), 'P3 endpoint: duplicate/no-resend log missing');
check(endpoint.includes('locks'), 'P3 endpoint: idempotency lock directory missing');
check(endpoint.includes("duplicate_no_resend"), 'P3 endpoint: duplicate/no-resend behavior missing');

const phpConfigExample = read('server/config/free-audit.config.example.php');
const envExample = read('server/config/free-audit.env.example');
check(phpConfigExample.includes('SMTP_PASSWORD_PLACEHOLDER'), 'P3 PHP config example: password placeholder missing');
check(phpConfigExample.includes('/absolute/path/outside/public-web-root'), 'P3 PHP config example: private location documentation missing');
check(envExample.includes('SMTP_PASSWORD_PLACEHOLDER'), 'P3 env example: password placeholder missing');
check(!/smtp_password\s*=\s*(?!SMTP_PASSWORD_PLACEHOLDER)[^\r\n]+/i.test(envExample), 'P3 env example may contain a live password');
check(!phpConfigExample.includes('smtp.gmail.com'), 'P3 config example unexpectedly contains a provider credential suggestion');

const php = spawnSync('php', ['-l', endpointPath], { cwd: root, encoding: 'utf8' });
if (!php.error && php.status !== null) {
  check(php.status === 0, `P3 endpoint PHP syntax: ${String(php.stderr || php.stdout).trim()}`);
}

try {
  const packageJson = JSON.parse(read('package.json'));
  check(packageJson.dependencies['conversational-form'] === '1.0.2', 'Pinned library is not conversational-form 1.0.2');
  check(packageJson.scripts && packageJson.scripts['validate:free-audit'], 'package.json missing validate:free-audit script');
} catch (error) {
  failures.push(`package.json validation failed: ${error.message}`);
}

if (failures.length) {
  console.error(`Free-audit validation failed (${failures.length}):`);
  failures.forEach(failure => console.error(`- ${failure}`));
  process.exit(1);
}

console.log('Free-audit validation passed.');
