# Conversational Form — Technical Decision and Implementation Handoff

**Date:** 2026-12-15  
**Status:** Selected for proof of concept; production adoption conditional on validation.  
**Context:** Self-service technical diagnostics for company AI adoption, automation and infrastructure.  
**Audience:** Developers and AI coding assistants continuing this project in another conversation.

## 1. Decision and rationale

Use **SPACE10 Conversational Form** as the initial presentation layer for interactive technical assessments. Build the diagnostic logic independently in vanilla JavaScript. The user explicitly prefers this library over Peekobot and explicitly excludes React. HTML, CSS and plain JavaScript are the baseline; no frontend framework, paid AI API, dedicated inference infrastructure or mandatory runtime backend.

The intended experience is a guided technical conversation: ask relevant questions, adapt to answers, acknowledge context, identify risks and generate actionable recommendations. The interface may resemble an AI assistant, but must not claim to use an LLM when it does not. The primary intellectual property is the diagnostic knowledge and evidence-backed recommendations, not the chat widget.

### Why this library

- Enhances ordinary HTML forms into one-question-at-a-time conversations.
- Supports branching, choice controls, reusable answers and programmatic interaction.
- Works with plain browser JavaScript and can be embedded in a static site.
- Customizable appearance through bundled themes, CSS overrides or custom SCSS.
- MIT license permits commercial modification and distribution subject to preserving notices.
- No model inference is required; the core assessment can run entirely on the client.

### Alternatives considered

| Alternative | Strength | Reason not selected initially |
|---|---|---|
| Peekobot | Tiny, dependency-free scripted conversations | More custom work for rich form controls and assessment UX |
| SurveyJS | Sophisticated forms, validation and branching | More conventional questionnaire experience; still a valid fallback |
| React ChatBotify | Rich chat UI | React explicitly excluded |
| HeyForm / Typebot | Visual flow authoring | Additional deployment and/or licensing complexity; not necessary |
| Local LLM / WebLLM | Flexible natural language | Download, hardware and latency costs; unpredictable diagnoses |
| Custom vanilla JS widget | Maximum control | Build more UI ourselves; fallback if library fails validation |

No comparative benchmarks were performed. The selection reflects product fit and user preference, not measured superiority.

## 2. Source of truth and version

- Repository: https://github.com/space10-community/conversational-form
- npm: https://www.npmjs.com/package/conversational-form
- License: https://github.com/space10-community/conversational-form/blob/master/LICENSE.md
- Live site: https://space10-community.github.io/conversational-form/
- Documentation: https://space10-community.github.io/conversational-form/docs/1.0.0/getting-started/

The npm listing reviewed on 2026-12-15 reports version **1.0.2**, published approximately seven years earlier. The official documentation is labeled 1.0.0 and its CDN example uses 1.0.1. These are distinct versions; pin the version used in a real deployment and verify API behavior on that exact version. Do not infer active maintenance from GitHub popularity. The age of the package is a significant adoption risk.

## 3. Installation

### Option A: Plain HTML, fastest proof of concept

Use the upstream documented, version-pinned CDN script (1.0.1). No bundler required. Serve the example over HTTP, not just file://. For production, vendor the reviewed assets locally instead of depending on a third-party CDN.

Save the following as `index.html`:

```html
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AI readiness diagnostic</title>
  <style>
    body { font: 16px system-ui, sans-serif; margin: 2rem auto;
           max-width: 760px; padding: 0 1rem; color: #172033; }
    #chat { position: relative; height: 540px; max-height: 70vh;
            border: 1px solid #dce2ea; border-radius: 16px; overflow: hidden; }
    #report { margin-top: 1rem; }
    #diagnostic fieldset { margin: 1rem 0; }
  </style>
</head>
<body>
  <h1>AI readiness diagnostic</h1>
  <p>Answer a few questions to identify potential governance gaps.
     This is a rule-based self-assessment, not a compliance audit.</p>
  <form id="diagnostic">
    <fieldset>
      <legend>Do employees use AI tools?</legend>
      <label><input type="radio" name="usage" value="yes"
        cf-questions="Do employees use AI tools?" required> Yes</label>
      <label><input type="radio" name="usage" value="no"> No</label>
      <label><input type="radio" name="usage" value="unknown"> Not sure</label>
    </fieldset>
    <fieldset>
      <legend>Is there an AI usage policy?</legend>
      <label><input type="radio" name="policy" value="yes"
        cf-questions="Is there a documented AI usage policy?" required> Yes</label>
      <label><input type="radio" name="policy" value="no"> No</label>
      <label><input type="radio" name="policy" value="unknown"> Not sure</label>
    </fieldset>
    <button type="submit">See results</button>
  </form>
  <div id="chat"></div>
  <section id="report" aria-live="polite"></section>
  <script src="https://cdn.jsdelivr.net/gh/space10-community/conversational-form@1.0.1/dist/conversational-form.min.js" crossorigin></script>
  <script>
    const form = document.querySelector('#diagnostic');
    const report = document.querySelector('#report');
    function diagnose(facts) {
      const findings = [];
      if (facts.usage === 'yes' && facts.policy === 'no') {
        findings.push('Potential governance gap: establish an AI usage policy.');
      }
      if (facts.usage === 'unknown' || facts.policy === 'unknown') {
        findings.push('Some controls remain unverified. Confirm them with the relevant team.');
      }
      return findings;
    }
    function renderReport() {
      const facts = Object.fromEntries(new FormData(form));
      const findings = diagnose(facts);
      report.replaceChildren();
      const heading = document.createElement('h2');
      heading.textContent = 'Preliminary findings';
      report.append(heading);
      const list = document.createElement('ul');
      for (const message of findings.length ? findings : ['No explicit gap detected by these two questions.']) {
        const li = document.createElement('li');
        li.textContent = message;
        list.append(li);
      }
      report.append(list);
    }
    form.addEventListener('submit', event => {
      event.preventDefault();
      renderReport();
    });
    if (window.cf?.ConversationalForm) {
      const wizard = new window.cf.ConversationalForm({
        formEl: form,
        context: document.querySelector('#chat'),
        theme: 'light',
        showProgressBar: true,
        hideUserInputOnNoneTextInput: true,
        preventAutoFocus: true,
        submitCallback: renderReport
      });
    } else {
      document.querySelector('#chat').hidden = true;
    }
  </script>
</body>
</html>
```

Run locally, for example:

```sh
python3 -m http.server 8000
```

Open http://localhost:8000. This is an illustrative integration, not a browser-tested deliverable. Verify radio group labels, submit behavior, form values and accessibility with the pinned release before using it in production.

### Option B: npm with a static-site build

```sh
npm install --save-exact conversational-form@1.0.2
```

```js
import { ConversationalForm } from 'conversational-form';
const wizard = ConversationalForm.startTheConversation({
  formEl: document.querySelector('#diagnostic'),
  context: document.querySelector('#chat')
});
```

Use a bundler or an existing Astro build to resolve the package import; a browser cannot resolve this bare npm import by itself. For Astro, put browser initialization inside a normal client-side `<script>` and keep the page content static. No React integration or hydration island is needed. Avoid accessing `document` at build time. Ensure initialization happens only once per mounted form; if client-side navigation is used, clean up instances during navigation. Keep the returned instance instead of relying on a shared global.

## 4. UI customization

Start with the light theme and override CSS in a scoped wrapper. The six documented themes are light, dark, red, green, blue and purple. Change typography, bubble styles, sizing, avatars, answer controls and spacing using the actual generated DOM selectors from the pinned library. Avoid assuming that private class names are stable. A fully custom stylesheet is possible by disabling the library's external stylesheet and supplying a complete reviewed replacement. This is more work than an override because the base layout must be reproduced.

Proposed design: restrained enterprise/AI assistant aesthetic, readable text, compact answer cards, subtle progress and visible results. The earlier interactive theme preview was a mockup, not a tested library screenshot.

Configuration options documented upstream:

```js
const wizard = new window.cf.ConversationalForm({
  formEl: document.querySelector('#diagnostic'),
  context: document.querySelector('#chat'),
  theme: 'dark',
  robotImage: 'text:AI', // Prefer a neutral advisor mark in production.
  userImage: 'text:You',
  showProgressBar: true,
  animationsEnabled: true,
  hideUserInputOnNoneTextInput: true,
  preventAutoFocus: true,
  userInterfaceOptions: {
    robot: { robotResponseTime: 300, chainedResponseTime: 200 },
    user: { showThinking: false, showThumb: false }
  }
});
```

Use short or zero delays, respect reduced-motion preferences, and avoid fake processing indicators. Charts, architecture diagrams, evidence upload and report cards should initially be separate DOM components alongside the conversation, not assumed to be native chat widgets.

Appearance documentation: https://space10-community.github.io/conversational-form/docs/1.0.0/appearance/  
Options: https://space10-community.github.io/conversational-form/docs/1.0.0/options/  
CSS playground: https://codepen.io/space10/pen/baeKWg

## 5. Integration capabilities and boundaries

| API | Use |
|---|---|
| `addTags(tagsData, addAfterCurrentStep, atIndex)` | Insert additional form tags programmatically |
| `addRobotChatResponse(message)` | Display trusted, contextual assistant messages |
| `addUserChatResponse(message)` | Insert a user-side message; do not confuse it with a validated answer |
| `getFormData(true)` | Obtain serialized form values; normalize and validate shape |
| `remapTagsAndStartFrom(index, setCurrentTagValue, ignoreExistingTags)` | Reconfigure flow position; test carefully before using for answer edits |
| `remove()` | Clean up an instance |
| `focus()` | Set focus intentionally |
| `flowStepCallback(dto, success, error)` | Validation hook configured at initialization; invoke one callback once |
| `submitCallback` | Generate the report rather than submitting to a server |

The library can insert questions and handle conditional flows, but it is not a diagnostic reasoning engine. Dynamic insertion, progress calculation, backtracking and removal of obsolete branches need a dedicated integration spike. Do not promise arbitrary custom message rendering until verified.

API reference: https://space10-community.github.io/conversational-form/docs/1.0.0/public-api/  
Conditional flow reference: https://github.com/space10-community/conversational-form/wiki/Conditional-Flow

## 6. Proposed architecture

```text
Static HTML / Astro page
        |
Conversational Form + scoped CSS
        |
Vanilla JavaScript adapter
        |
Assessment session + question selector + rule evaluator
        |                       |
Versioned JSON definitions     Evidence adapters (optional)
        |
Findings + report renderer
```

Suggested directory structure:

```text
src/diagnostics/
  engine/
    evaluate.js
    select-question.js
    session.js
    validate-definition.js
  adapters/
    conversational-form.js
  definitions/
    ai-readiness.json
    automation-fit.json
    infrastructure.json
  ui/
    diagnostic.css
    report.js
  tests/
    evaluate.test.js
    select-question.test.js
```

Use native JS modules and JSDoc if useful. No TypeScript requirement. Start with small pure functions rather than adopting an elaborate rules framework. JSON Rules Engine (https://github.com/CacheControl/json-rules-engine) remains optional if rules become sufficiently complex. The engine must not import the UI library or depend on the DOM. The adapter alone knows the library's API and answer encoding.

### Assessment definition example

```json
{
  "id": "ai-readiness",
  "version": 1,
  "questions": [
    {"id":"usage", "text":"Do employees use AI?", "options":["yes","no","unknown"]},
    {"id":"policy", "text":"Is there an AI policy?", "options":["yes","no","unknown"],
     "when":{"fact":"usage","equals":"yes"}}
  ],
  "rules": [
    {"id":"missing-policy", "all":[{"fact":"usage","equals":"yes"},{"fact":"policy","equals":"no"}],
     "finding":{"severity":"high","title":"Potential governance gap","recommendation":"Establish an acceptable-use policy."}}
  ]
}
```

The schema is proposed, not an upstream Conversational Form format. A compiler/adapter translates it into HTML or supported tags. Validate every definition, unique IDs, references, allowed operators and reachable paths. Distinguish absent, explicitly unknown, not applicable and verified facts. Never interpret missing answers as false.

### Runtime algorithm

1. Load and validate a versioned assessment definition.
2. Ask an eligible initial question; normalize and validate each answer.
3. Update facts and evaluate rule states: matched, disproved or unresolved.
4. Find unanswered questions applicable to the current facts.
5. Ask the highest-priority eligible question; repeat until completion or the user stops.
6. Generate findings with severity, evidence references, recommendation and unresolved controls.
7. When an earlier answer changes, invalidate dependent answers and recompute findings and question eligibility.

For MVP, fixed ordering plus conditional eligibility is sufficient. Later rank candidate questions using normalized inputs: 35% risk severity, 30% unresolved rule value, 20% contextual relevance, 15% answer ease. These are proposed heuristic weights, not empirically validated probabilities. Mandatory questions override the ranking. Use deterministic tie-breaking. Avoid Bayesian inference until real data warrants it.

## 7. Product scope

First assessment: AI adoption and readiness. Second: agents versus conventional automation. Third: backend infrastructure health. Shared engine, independent definitions, independent entry pages. Begin with 10–15 carefully validated questions in the first assessment, then expand based on feedback.

Core deliverables: conditional questions, contextual explanations, report, restart, unanswered/unknown handling, and accessible ordinary form fallback. Optional: answer editing, export, progress by completed required controls, lead capture with consent. Future: NLP classification, direct integrations and premium expert review.

For actual infrastructure inspection, integrate existing scanners rather than presenting a questionnaire as a verified audit. Candidates: Prowler (https://github.com/prowler-cloud/prowler), Checkov (https://github.com/bridgecrewio/checkov), Trivy (https://github.com/aquasecurity/trivy). Initially accept sanitized JSON exports only if needed; never request cloud credentials in a public wizard. Direct cloud scanning typically requires a separate execution environment and security design.

## 8. Security, privacy and performance

- No mandatory external calls during assessment in production; self-host pinned JS, styles and assets. Verify network behavior, including external stylesheet loading and avatars.
- Treat answers as untrusted. Render report text with `textContent`; avoid passing raw user strings into potentially HTML-rendering library APIs. Test XSS in both chat and report. Do not evaluate rule strings with `eval` or `new Function`.
- Default to in-memory sessions for sensitive business information. If localStorage resume is introduced, opt in, expire data and offer clear/reset. Never collect secrets, keys or raw sensitive customer data.
- A browser-side assessment is user-modifiable and is not authoritative for paid entitlement, verified compliance or server-side actions. Add server validation when those capabilities exist.
- Test keyboard navigation, focus management, screen readers, reduced motion and small screens. Provide conventional form fallback if the conversation is inaccessible or fails.
- Measure compressed asset sizes, startup and interaction latency on representative devices before committing to a performance budget. No bundle-size benchmark has been performed.
- Retain MIT notices; audit transitive dependencies and build tooling. Pin versions and lockfiles. If the old package cannot meet requirements, replace the adapter or maintain a minimal reviewed fork.

## 9. Implementation and acceptance plan

### Phase 0 — compatibility spike (proposed 2–4 hours)

Install exact version, run an ordinary radio/text/checkbox assessment, check conditional questions, dynamic insertion and cleanup. Confirm stylesheet loading, mobile layout and serialized data shapes. Check dependency vulnerabilities, inspect rendering of user input and validate keyboard-only use. If major issues cannot be fixed cheaply, choose a native JS renderer instead.

### Phase 1 — first reusable diagnostic

Create a small definition, pure rule evaluator, adapter and report. Add deterministic unit tests and browser end-to-end tests (Playwright is an option, not a runtime dependency). Use an existing static hosting pipeline where available.

Acceptance criteria:

- Runs with no React, Vue, Angular or AI API.
- Same input and definition version produce the same findings.
- Ineligible branches are skipped; unknown answers do not imply controls are absent or present.
- Reports identify evidence as self-reported, inferred or scanner-verified.
- Restart clears session; answer revision is either implemented safely or clearly excluded from the first release.
- Second assessment can be configured without editing the reasoning engine.
- No assessment data is transmitted without explicit user authorization.
- Production version meets chosen accessibility, dependency and performance checks.

Earlier discussion estimated 38–60 engineering hours for the first reusable product and 8–20 hours for additional questionnaire-based definitions. Those are rough estimates, not commitments; scanner integration, extensive accessibility remediation and content validation can materially increase effort.

## 10. Research references for assessment design

- Adaptive questionnaire research: https://link.springer.com/article/10.1186/s12911-024-02742-6
- GOV.UK form structure: https://www.gov.uk/service-manual/design/form-structure
- Conversational interfaces versus forms: https://pmc.ncbi.nlm.nih.gov/articles/PMC9606606/
- AWS Well-Architected Tool: https://docs.aws.amazon.com/wellarchitected/latest/userguide/tool.html
- OWASP SAMM assessments: https://owaspsamm.org/assessment/

These are references identified in the earlier research conversation, not a new systematic review. Use them to inform question selection, evidence and assessment content, not as proof of commercial demand. The library repository, installation, appearance, options, public API, npm version and license were rechecked for this handoff.

## 11. Instructions for the next development conversation

Treat this document as the current architecture decision record. Preserve the user's explicit vanilla JavaScript constraint and preference for Conversational Form. Do not introduce React, mandatory LLM calls, database, authentication, backend or a visual workflow builder just to implement the first questionnaire. Begin by verifying the selected library in the actual target site. Then create the smallest working reusable assessment with an independent engine and report. Clearly distinguish confirmed decisions, implementation suggestions and unresolved technical risks. If a library feature does not work as documented, demonstrate the problem and propose the smallest replacement or workaround.

**Open decisions:** actual hosting/site integration, final visual theme, precise diagnostic questions and evidence sources, whether lead capture is required, whether answer editing is mandatory for the initial launch, and production acceptance thresholds. No package installation or browser execution was performed in preparing this handoff.
