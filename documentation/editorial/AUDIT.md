# Documentation audit

Date: 2026-12-15

## Findings

1. The original Markdown handoffs were mixed with deployable HTML files at the
   root of `docs/`. Conversation logs were removed. Durable editorial rules,
   content inventory, research and commercial material remain as working
   documents; public site files remain in `docs/`.
2. The durable material was split by maintainable purpose: voice, content,
   research, commercial offers and questionnaires.
3. The original conversation logs were removed after their reusable knowledge
   was extracted.
4. The published HTML and the matching copies in the repository root have
   identical hashes for `index.html`, `blog-en.html`, `blog-es.html` and
   `blog-post-01-es.html`. This currently provides identical deployments, but
   maintaining two copies manually creates drift risk.
5. `blog-en.html` declares `lang="es"` in its opening HTML tag, despite being
   the English blog page. It has no clear description or canonical metadata
   in the initial document head.
6. The HTML files are public deliverables, while Markdown documentation is
   working material. Keeping those categories separate prevents internal
   records from being mistaken for published content.

## Recommended structure

The reorganization follows an audience-and-purpose model:

- `docs/` - public deployment entry point, reserved for GitHub Pages
- `documentation/` - repository documentation and working records
- `documentation/editorial/` - editorial operations and working records

Future content should add focused subdirectories when a real category exists,
for example `editorial/strategy/`, `editorial/backlog/` or
`editorial/published/`. Avoid splitting a document merely to reduce file size;
split only when sections become independently reusable or independently owned.

## Current reorganization

The reusable editorial material is separated into maintainable working records:

- `documentation/editorial/content/` - backlog and publication status
- `documentation/editorial/voice/` - editorial voice and style
- `documentation/editorial/research/` - SOH, evidence and MCP snapshots
- `documentation/editorial/commercial/` - offer copy and commercial decisions
- `documentation/editorial/questionnaires/` - questionnaire copy and lead-capture
  specifications
- `documentation/technical/` - implementation decisions and proof-of-concept
  technical references

## Maintenance recommendations

1. Establish one source of truth for each public HTML file and copy it into
   `docs/` only during publication.
2. Add `lang="en"` to `blog-en.html` and `lang="es"` to Spanish pages.
3. Add title, description, canonical URL and Open Graph metadata to public
   article pages.
4. Convert proposals to statuses and add owners and validation dates before
   publishing.
5. Validate every claim, example and service offer independently before it
   becomes public copy.

## New strategy document audit

The file `Left Right Systems - Estrategia editorial.md` contains multiple
content types that must not be reused as if they had the same status:

- confirmed editorial principles;
- backlog definitions;
- LinkedIn drafts in Spanish and English;
- complete blog drafts;
- hypothetical metrics and examples;
- public claims about experience and service history;
- commercial proposals that are not yet approved.

Required reconciliations:

1. Move the source into `documentation/editorial/source/` and preserve it as
   recoverable editorial source material.
2. Extract complete drafts only into `content/drafts/`, marked as draft.
3. Keep the stable voice in `voice/left-right-systems.md`.
4. Keep confirmed evidence in `research/`.
5. Keep offers only in `commercial/offers.md`.
6. Institutional claims were approved for publication.
7. Article 01 and its LinkedIn post are published as mirrors. They are not
   separate content decisions.
8. The current CTA opens an email using the subject `Workshop de oportunidades`;
   keep this behavior unless the team explicitly changes it.
9. MCP is confirmed open source for editorial use; no additional license
   verification was requested.
10. Article evidence should receive an independent source review before new
   claims are added or existing claims are changed.
11. Editorial responsibility remains pending where no owner is confirmed.

## Evidence review result

An initial source review found:

- Baymard’s published page supports the 17% long or complicated checkout
  claim in its US shopper segment.
- J-PAL supports the 15.7 percentage-point result for dependent FAFSA
  participants receiving assistance and information.
- GOV.UK supports the completed-over-started measurement framework and
  save-and-return guidance. The previous `/measuring-completion-rate` link
  was stale; the published article and maintainable drafts now use the
  `/measuring-success/measuring-completion-rate` URL.

## External guidance used

- [Diátaxis](https://diataxis.fr/) recommends organizing documentation around
  four user needs: tutorials, how-to guides, reference and explanation.
- [Google Developer Documentation Style Guide](https://developers.google.com/style/tone)
  recommends clear, conversational, respectful and accessible writing.

These principles are applied here by separating public output and working
reference by purpose rather than organizing files only by filename or creation
date.
