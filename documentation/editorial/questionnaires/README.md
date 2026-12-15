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
not require a backend: a review request prepares a `mailto:` draft for
`info@leftright.systems`; it does not store or automatically send answers.

The exact implementation behavior is:

1. Ask for the task before the priority and workflow.
2. Ask the priority as one choice, with a required brief follow-up for Other.
3. Ask for the current workflow, then variability, in that order.
4. Ask one optional difficult-case question only for unknown variability.
5. Ask existing-AI-use status. No, and believe-it-can-be-done-without-AI,
   branch to Continue with this task or Choose another task.
6. Ask the AI tool, step and unresolved result only for Yes, Testing or Tried
   and stopped.
7. Ask tools and approvals separately and optionally.
8. Show a preliminary result with a finding, evidence used, what to verify and
   one measurement before asking for review or contact.
9. Apply stable/rules, stable plus interpretation, investigation-heavy,
   unknown variability and approval constraints in the result.
10. Ask for review consent. Request a valid reply email only when review is
    requested.
11. Preview all answers, allow field editing, and prepare a mailto draft.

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

- Add CRM or database storage only after P1 provider and retention decisions.
- Public index/menu strategy for the hidden diagnostic pages.
- Expanded evidence inputs and more detailed test coverage.
- Accessibility audit and completion-rate optimization.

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
