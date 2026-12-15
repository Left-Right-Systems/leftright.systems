# Free audit questionnaire agent handoff

## Objective

Continue the implementation of the hidden bilingual free-audit experience for
Left Right Systems. P0 is implemented on `feature/free-audit-questionnaire`;
further work should improve delivery, validation and accessibility without
changing the approved P0 behavior without approval.

## Source of truth

Read these files before changing the implementation:

- [`README.md`](./README.md) - questionnaire scope and page strategy.
- [`article-09.md`](./article-09.md) - original questionnaire content and
  commercial context.
- [`../../technical/conversational-form-diagnostics.md`](../../technical/conversational-form-diagnostics.md)
  - library selection, constraints and implementation notes.
- [`../voice/left-right-systems.md`](../voice/left-right-systems.md) - voice.

## Implemented files

- [`../../../../docs/free-ai-audit.html`](../../../../docs/free-ai-audit.html)
  - Spanish hidden page.
- [`../../../../docs/free-ai-audit-en.html`](../../../../docs/free-ai-audit-en.html)
  - English hidden page.
- [`../../../../docs/assets/conversational-form/`](../../../../docs/assets/conversational-form/)
  - vendored Conversational Form assets.
- [`../../../../package.json`](../../../../package.json) - pinned dependency.
- [`../../../../package-lock.json`](../../../../package-lock.json) - exact lock.

Matching root copies exist for the repository's current static-site workflow.
Edit the `docs/` copies first, verify them, then mirror synchronized files.

## P0 status

- The page is not in the site menu.
- The HTML includes `noindex,nofollow,noarchive`.
- The Spanish and English implementations use the approved question order.
- The first question asks for the task to improve.
- Priority is a required single choice with Other and a brief description.
- The workflow, variability, AI use, AI tool, tools and approvals follow the
  approved branches.
- Unknown variability asks one optional difficult-case question.
- AI tool is asked only for Yes, Testing or Tried and stopped.
- Tools and approvals are merged into one optional 6-of-7 question.
- No and believe-it-can-be-done-without-AI offer Continue or Choose another
  task. Choosing another task resets derived answers and returns to task.
- Skip, uncertainty and unanswered approval requirements remain unknown.
- The preliminary result appears before review consent or email.
- Stable/rules, stable plus interpretation, investigation-heavy and unknown
  findings preserve approval constraints.
- The result includes finding, evidence used, what to verify and one measure.
- Review consent is optional; a valid reply email appears only when review is
  requested.
- Answers have preview and edit controls before server submission or mailto fallback.
- Suggestions fill editable fields and do not auto-submit.
- The ordinary HTML form remains the fallback.
- Submission remains `mailto:` to `info@leftright.systems`; no backend or
  database is used.
- Sensitive-information and privacy notices are present in both languages.

## P1 priorities

1. ✅ The browser flow now exposes an optional `data-submission-endpoint`
   configuration for a server or hosted form handler.
2. ✅ Spanish and English track privacy-safe events for question completion,
   result, preview, review, mailto fallback and endpoint submission.
3. ✅ Conversation headings receive focus and the chat is a labeled live region.
4. ✅ The fallback form makes email conditional on review consent.
5. ✅ The review preview offers copy and retry/copy status.
6. Pending provider decision: choose the endpoint, verified sender, Reply-To
   policy and retention period.
7. Pending external verification: accepted receipt and server-side retry
   behavior require a real endpoint.
8. Pending browser acceptance: complete full keyboard and screen-reader tests
   for both languages.

## P2 priorities

### Implemented locally

1. ✅ The workflow and difficult-case stages collect optional evidence text.
2. ✅ Evidence source, unresolved and unknown indicators are available in both
   languages and remain optional.
3. ✅ Evidence and evidence status are included in the preview, mailto draft,
   copy/export text and optional endpoint payload.
4. ✅ Privacy-safe P2 instrumentation hooks record questionnaire start, first
   answer, workflow completion, branch selection, result completion and review
   sent. Hooks do not include free-text answer values.
5. ✅ Static browserless validation covers bilingual question order, required
   fields, branches, mailto/payload presence, endpoint option, noindex and
   root/docs/asset parity.

### P2 boundaries

- Public indexing and navigation remain blocked until explicit approval.
- CRM/database provider selection and server-side answer retention remain
  blocked until P1 decisions are completed.
- No provider, credentials or database configuration has been invented or
  committed.
- `mailto:` remains the ordinary fallback; an endpoint is optional and remains
  unconfigured.
- The pinned Conversational Form 1.0.2 assets remain unchanged.

## P3 delivery status

P3 is implemented locally without credentials, deployment or live email:

- [`../../../../server/php/free-audit.php`](../../../../server/php/free-audit.php)
  is the PHP POST endpoint. It does not belong in the static `docs/` location.
- Public browser endpoint placeholder:
  `https://api.leftright.systems/free-audit.php`
- Allowed browser origins: `https://leftright.systems`,
  `https://www.leftright.systems`, and local preview origins configured only
  for development (for example `http://localhost:8000`).
- SMTP supports native sockets for `tls://` or STARTTLS plus authenticated
  `AUTH LOGIN`. The real endpoint may use environment variables or a private
  PHP config outside the public web root.
- Private config examples are in
  [`../../../../server/config/free-audit.config.example.php`](../../../../server/config/free-audit.config.example.php)
  and
  [`../../../../server/config/free-audit.env.example`](../../../../server/config/free-audit.env.example).
- The populated config and SMTP credentials are never committed. Set
  `FREE_AUDIT_PRIVATE_CONFIG` to an absolute private config path or set
  `FREE_AUDIT_PRIVATE_DIR` plus the `FREE_AUDIT_SMTP_*` environment variables.
- Private runtime files belong under a hosting directory outside
  `DOCUMENT_ROOT`, for example
  `/var/www/private/leftright-free-audit/`:
  delivery log `/var/www/private/leftright-free-audit/log/delivery.log.jsonl`,
  duplicate log `/var/www/private/leftright-free-audit/log/duplicates.log.jsonl`,
  request-id locks `/var/www/private/leftright-free-audit/locks/`,
  and IP counters `/var/www/private/leftright-free-audit/rate/`.
- `From` is `LeftRight Systems <diagnostico@leftright.systems>`, `To` is
  `info@leftright.systems`, and `Reply-To` is the validated visitor email.
- The delivery log contains only `request_id`, UTC `timestamp`, `language`,
  `source_page` and `status`. Delivery statuses are `accepted`,
  `confirmed_failed`, or `uncertain`.

### P3 setup

1. Provision the PHP endpoint on a PHP-capable host outside the static docs
   deployment. Do not assume BanaHosting executes PHP from `docs/`.
2. Copy the PHP config example to an absolute private path outside
   `DOCUMENT_ROOT`, replace placeholders, set permissions to restrict access,
   and point `FREE_AUDIT_PRIVATE_CONFIG` to it.
3. Alternatively export the `FREE_AUDIT_SMTP_*`, private-directory and allowed
   origins variables documented in the env example.
4. Set `data-submission-endpoint` in both HTML copies to the real public HTTPS
   endpoint when approved. It remains empty for this P3 handoff.
5. Add the real hosted URL to CORS allowed origins and verify the Origin exact
   match. The static pages must not contain a guessed endpoint.
6. Test mock delivery first:
   set `FREE_AUDIT_SMTP_MOCK=1` and choose
   `FREE_AUDIT_SMTP_MOCK_RESULT=accepted|confirmed_failed|uncertain`.
   Remove mock mode before live SMTP verification.
7. Reconcile provider/SMTP evidence against `request_id` and the exact subject
   containing that ID. Never resend an `accepted` or `uncertain` request.
   Retry a `confirmed_failed` request only with the same request ID.
8. Starting a different task creates a new session request ID. Retries keep the
   current request ID so the server can verify that the canonical payload has
   not changed.
9. Local P3 mock tools are available:
   `npm run serve:free-audit-mock` and `npm run test:free-audit-p3`.

## Do not change without approval

- Do not index or add the page to navigation unless requested.
- Do not call the output an audit, certification or compliance result.
- Do not imply that AI reasons or makes decisions unless an implemented model
  is actually used.
- Do not collect sensitive data in the question or email body.
- Do not add paid APIs or React without a separate architectural decision.
- Do not remove the HTML fallback.
- Do not change the pinned Conversational Form version without browser testing.

## Validation commands

```sh
npm install
npm run serve
```

Preview:

- Spanish: `http://localhost:8000/free-ai-audit.html`
- English: `http://localhost:8000/free-ai-audit-en.html`

## Completion definition

Work is complete only when another agent or human has verified:

- each language opens the correct localized page;
- suggestions fill and submit the active question;
- all required answers are enforced;
- email generation contains the correct subject and complete answers;
- the fallback form works if the library asset fails;
- keyboard and screen-reader behavior is usable;
- the page remains excluded from search indexes and menus.
