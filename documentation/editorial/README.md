# Editorial workflow

Use this guide to plan, draft, review, and publish LeftRight Systems blog
articles and LinkedIn posts. Keep editorial records in this directory. Put
deployable website files in [`docs/`](../../docs/).

## Take a post from idea to publication

1. **Capture the idea.** In the [backlog](./content/backlog.md), record the
   intended audience, channel, main point, outline, and questions to resolve.
   Add the owner if you know who will write it.
2. **Write the draft.** In [`content/drafts/`](./content/drafts/), create a
   Markdown file. Include the title, language, draft status, and source in the
   file metadata. Use a filename that identifies the topic, channel, and
   language. Link the draft from the backlog entry. Record evidence and open
   claims in [`research/`](./research/) and link the relevant notes from the
   draft.
3. **Review the post.** Use the [review checklist](#review-a-post) for the
   draft. Discuss changes for one post in its draft review. For a proposed
   change that applies across posts, discuss it in a pull request and record
   the agreed rule in the [voice guide](./voice/left-right-systems.md).
4. **Prepare the website version.** For a blog post, add the approved HTML
   and update the index for its language in [`docs/`](../../docs/). Check the
   title, description, canonical URL, social preview metadata, headings, link
   destinations, and language switch where applicable. Preview the listing
   and article before publishing.
5. **Record publication.** Once a post is live, save the published copy in
   [`content/published/`](./content/published/) and update the
   [content inventory](./content/README.md#published-articles) and the backlog
   entry. Link each published language and channel. Link related records
   explicitly because backlog IDs and website article numbers can differ.

## Review a post

- **Structure.** Open with a recognizable operational problem. Explain what
  you observed, what you infer, which alternatives fit, and how you would
  measure the result.
- **Format.** For LinkedIn, aim for 100–180 words, one idea, and one genuine
  question. Give readers enough context to use the post on its own. For the
  blog, develop the technical approach, alternatives, limits, and metrics.
- **Evidence.** Check each number and factual claim against its source. Label
  hypothetical examples. Verify customer, team, privacy, and security claims
  before publication.
- **Call to action.** Choose one action that fits the post. Check the offer
  and destination against the [commercial record](./commercial/offers.md).
  Resolve any differences between the record and the page during review.

For the full checklist, see the [voice guide's publication checks](./voice/left-right-systems.md#publication-checks).
For AI-assisted drafting or editing, use the [editorial agent prompt](./voice/AGENT_PROMPT.md).

## Related records

- Use [`questionnaires/`](./questionnaires/) for lead capture copy and
  implementation specifications.
- Use [`source/`](./source/) to trace earlier drafts or decisions. Use the
  maintained voice, content, research, and commercial records for current
  guidance.

## Status rules

- `Confirmado`: explicit in a source or approved decision.
- `Recuperado`: reconstructed retrospectively.
- `Estimado`: inferred chronology or classification.
- `Propuesto`: suggested but not approved.
- `Pendiente`: requires validation before use.
