# Free audit questionnaire agent handoff

## Objective

Continue the implementation of the hidden bilingual free-audit experience for
Left Right Systems. The first proof of concept is implemented; further work
should improve completion quality, validation, accessibility and delivery,
not replace the current architecture without approval.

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

## Current behavior

- The page is not in the site menu.
- The HTML includes `noindex,nofollow,noarchive`.
- The conversational UI starts automatically.
- The normal HTML form is a fallback and is visually hidden during library use.
- Each text question has clickable suggestions.
- Variability and priority use radio controls.
- The final result is an orientation, not a compliance or security finding.
- Submitting opens a pre-filled `mailto:` message for
  `info@leftright.systems`.
- No submission is stored or sent to a backend.

## Immediate priorities

1. Complete a browser test for every branch and submit state.
2. Add accessible labels and keyboard testing to suggestion chips.
3. Preserve custom input when a user types instead of selecting a suggestion.
4. Decide whether `name` and `company` fields belong in the final implementation.
5. Validate email format and required fields before the mailto is generated.
6. Decide whether to send the response by email only or add secure storage.
7. Replace hypothetical preliminary findings with approved diagnostic rules.
8. Add a privacy notice and retention statement before backend or CRM storage.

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
