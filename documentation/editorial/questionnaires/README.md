# Editorial questionnaires

Questionnaire copy, lead-capture requirements and implementation notes belong
in this directory. They are kept separate from commercial offers because a
questionnaire can support diagnosis without defining a service or price.

## Current questionnaires

- [`article-09.md`](./article-09.md)

## Hidden diagnostic page

The free-audit questionnaire is published at
[`free-ai-audit.html`](../../../docs/free-ai-audit.html), but it is excluded
from the menu and marked `noindex,nofollow,noarchive`.

It uses the pinned Conversational Form browser package and falls back to a
normal HTML form if the library is unavailable. Submissions generate a
pre-filled email for `info@leftright.systems` with the subject
`Workshop de oportunidades`.
