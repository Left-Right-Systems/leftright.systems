const fs = require('fs');
const path = require('path');
const crypto = require('crypto');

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
  check(html.includes('function buildMailto()'), `${label}: mailto builder missing`);
  check(html.includes('function buildSubmissionPayload'), `${label}: submission payload builder missing`);
  check(html.includes('mailto:info@leftright.systems'), `${label}: mailto recipient missing`);
  check(html.includes('fetch(endpoint'), `${label}: optional endpoint POST missing`);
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
  '¿Qué herramienta usaron, en qué paso y qué quedó pendiente?',
  '¿Qué herramientas usan en esta tarea?',
  '¿Qué paso necesita aprobación?',
  '¿Querés que revisemos tu caso?'
], 'Spanish question order');

checkOrder(english, [
  'What task would you like to improve?',
  'What would you like to improve first?',
  'How does your team handle a typical case today?',
  'What usually changes from one case to the next?',
  'Do you already use AI for any part of this task?',
  'Which tool did you use, at what step, and what did it leave unresolved?',
  'What tools do you use for this task?',
  'Which step needs approval?',
  'Would you like us to review your case?'
], 'English question order');

for (const [html, label] of [[spanish, 'Spanish'], [english, 'English']]) {
  check(/<input name="task" required>/.test(html), `${label}: fallback task field is not required`);
  check(/<input type="radio" name="priority"[^>]*required>/.test(html), `${label}: fallback priority choice is not required`);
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
