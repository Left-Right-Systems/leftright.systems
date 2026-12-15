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
- Tools and approvals are separate optional questions.
- No and believe-it-can-be-done-without-AI offer Continue or Choose another
  task. Choosing another task resets derived answers and returns to task.
- Skip, uncertainty and unanswered approval requirements remain unknown.
- The preliminary result appears before review consent or email.
- Stable/rules, stable plus interpretation, investigation-heavy and unknown
  findings preserve approval constraints.
- The result includes finding, evidence used, what to verify and one measure.
- Review consent is optional; a valid reply email appears only when review is
  requested.
- Answers have preview and edit controls before mailto submission.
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

1. Add CRM or database storage only after P1 decisions are complete.
2. Decide whether to index or add these pages to navigation.
3. Add richer evidence inputs and evidence collection.
4. Extend test coverage and continue completion-rate optimization.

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
