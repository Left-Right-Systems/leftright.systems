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

It uses the pinned Conversational Form browser package and falls back to a
normal HTML form if the library is unavailable. Submissions generate a
pre-filled email for `info@leftright.systems` with the subject
`Workshop de oportunidades`.

## Implemented structure

1. Informational introduction explaining rules, workflows and agents.
2. Conversational questions for:
   - process to improve;
   - current workflow;
   - process variability;
   - priority;
   - tools and approvals;
   - email.
3. Clickable suggestions for every text question except email.
4. One-choice controls for variability and priority.
5. A preliminary, non-diagnostic report.
6. A mailto CTA that includes the answers and source page.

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
