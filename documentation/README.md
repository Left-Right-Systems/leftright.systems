# Repository documentation

This directory contains project documentation and working records.

It is separate from [`docs/`](../docs/), which is reserved for GitHub Pages
deployment.

## Sections

- [`editorial/`](./editorial/) - editorial operations and reusable agent guidance
- [`technical/`](./technical/) - implementation references, integration guidance
  and proof-of-concept decisions

## Website publishing

GitHub Pages publishes `docs/` from the `main` branch to
[leftright.systems](https://leftright.systems/). Edit pages and their assets
directly in `docs/`. Run
`npm run serve` from the repository root to preview that directory at
[localhost:8000](http://localhost:8000/).

The [shop draft](../drafts/shop.html) stays in the repository outside the
Pages source directory.

Keep editorial records in `documentation/`. The PHP delivery endpoint and
its configuration live in [`server/`](../server/) and deploy separately
from GitHub Pages.
