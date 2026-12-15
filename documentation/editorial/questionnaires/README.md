# Editorial questionnaires

Questionnaire copy, lead-capture requirements and implementation notes belong
in this directory. They are kept separate from commercial offers because a
questionnaire can support diagnosis without defining a service or price.

## Current questionnaires

- [`article-09.md`](./article-09.md)
- [`free-audit-decisions.md`](./free-audit-decisions.md) — approved question order, branching and direct email submission

## Hidden diagnostic page

The free-audit questionnaire has Spanish and English implementations:

- [`free-ai-audit.html`](../../../docs/free-ai-audit.html) — Spanish
- [`free-ai-audit-en.html`](../../../docs/free-ai-audit-en.html) — English

Both are excluded from the menu and marked `noindex,nofollow,noarchive`.

## P0 implementation status

The P0 flow is implemented on `feature/free-audit-questionnaire`. It preserves
the pinned Conversational Form assets and the ordinary HTML fallback. P0 does
not require a backend: a review request uses `mailto:` as a fallback for
`info@leftright.systems`; it does not store answers automatically.

The exact implementation behavior is:

1. Ask for the task before the priority and workflow.
2. Ask the priority as one choice, with a required brief follow-up for Other.
3. Ask for the current workflow, then variability, in that order.
4. Ask one optional difficult-case question only for unknown variability.
5. Ask existing-AI-use status. No, and believe-it-can-be-done-without-AI,
   branch to Continue with this task or Choose another task.
6. Ask the AI tool, step and unresolved result only for Yes, Testing or Tried
   and stopped.
7. Ask tools and approvals together as one optional 6-of-7 question.
8. Show a preliminary result with a finding, evidence used, what to verify and
   one measurement before asking for review or contact.
9. Apply stable/rules, stable plus interpretation, investigation-heavy,
   unknown variability and approval constraints in the result.
10. Ask for review consent with No selected by default. Request a valid reply email only when review is
    requested.
11. Preview all answers, allow field editing, show that confirming sends a new
    email, and submit through the configured endpoint or remain unconfigured.

Suggestions fill editable fields but never submit them automatically. Switch to
another task clears task-derived answers and restarts the task question.
Sensitive-information and privacy notices are shown before review submission.

## Remaining work

### P1

- Decide and configure a server-side endpoint or hosted form handler.
- Confirm the verified sender and Reply-To policy.
- Confirm receipt behavior and add a visible accepted/failure state.
- Retain answers on failure and offer retry.
- Decide provider and answer-retention policy.
- Validate and test every branch in both languages.
- Add completion metrics for first answer, workflow, result shown and review
  sent separately by language.

### P2

- CRM or database storage remains blocked until P1 provider and retention
  decisions are complete.
- Public index/menu strategy remains blocked until explicit approval.
- Expanded evidence inputs and browserless test coverage are implemented
  locally.
- Accessibility audit and completion-rate optimization continue separately.

## P2 content/status block

The safe P2 implementation adds optional evidence, evidence source,
unresolved/unknown indicators and privacy-safe completion/branch hooks to the
Spanish and English workflow. Evidence text is included only in the visitor
preview and in an explicitly requested mailto or configured endpoint payload;
instrumentation properties contain enums and delivery status, never free-text
answer values.

The following external decisions remain blocked:

- Public indexing and adding these hidden pages to navigation or sitemap.
- Selecting a CRM/database provider and retaining answers server-side.
- Configuring verified sender, Reply-To policy and server-side retention.

No endpoint, credentials or provider configuration are committed. The
`mailto:` fallback, hidden status, pinned library and ordinary HTML fallback
remain unchanged.

## Implemented structure

1. Informational introduction explaining rules, workflows and agents.
2. Approved bilingual question order with dynamic branching.
3. Editable suggestion examples for text answers.
4. Radio controls for every single-choice question.
5. A preliminary result and required answer preview/edit flow.
6. A mailto CTA that includes answers, result and source page.

## SEO and GEO strategy

- Keep the pages in the menu and sitemap only if the team later decides to
  publish them.
- Preserve the current `noindex,nofollow,noarchive` directive until the page
  has an approved public content strategy.
- Keep descriptive HTML headings and explanatory prose before the interactive
  component so crawlers and AI systems can understand the page's purpose.
- Keep only the Service structured data when it is accurate and independently
  approved.
- Do not describe the result as a compliance audit or certified assessment.

## CTA routing

- Spanish pages route to `free-ai-audit.html`.
- English pages route to `free-ai-audit-en.html`.
- The final action generates an email and does not store submissions in a
  database or send them to a backend.

## P1 delivery status

- Both pages support an optional `data-submission-endpoint` configuration.
- Without an endpoint, review submission opens a `mailto:` draft and clearly
  explains that delivery cannot be confirmed.
- With an endpoint, the page POSTs JSON and distinguishes accepted, failed and
  retried submissions.
- The provider, verified sender, Reply-To behavior and retention policy are
  not yet configured.

## P3 delivery implementation status

P3 is complete as a local implementation and remains undeployed. The PHP
endpoint validates origin, JSON size, fields, values and source page; applies
an IP rate limit and a request-ID lock; writes private JSONL delivery and
duplicate logs; and sends through native SMTP or a mock result. Credentials
and private runtime paths are not stored in Git.

The public endpoint URL placeholder is
`https://api.leftright.systems/free-audit.php`. The static
`data-submission-endpoint` remains empty until a real PHP-capable host and URL
are configured. Allowed origins and private setup are documented in
`AGENT_HANDOFF.md` and `free-audit-decisions.md`. BanaHosting's static
`docs/` location must not be assumed to execute PHP.

Uncertain or accepted outcomes cannot be retried by the browser or endpoint:
accepted and uncertain locks prevent resend; confirmed failures may be retried
with the same request ID. Delivery reconciliation uses the private request-ID
delivery log and the SMTP/provider record for the matching subject.

Local P3 tools:

- `npm run serve:free-audit-mock` starts a mock endpoint on
  `http://127.0.0.1:8091/free-audit.php`.
- `npm run test:free-audit-p3` verifies accepted, confirmed-failure, uncertain
  and duplicate behavior without SMTP.
- `npm run validate:free-audit` verifies page, payload, noindex and asset parity.

Live setup still requires BanaHosting PHP placement, private credentials,
private runtime paths and the real public endpoint. No live SMTP or deployment
is performed by these local tools.
