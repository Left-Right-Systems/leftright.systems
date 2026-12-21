# Website design guidelines

This is a source-code audit of the homepage (`docs/index.html`, Spanish and English via the language button), blog index and article (`docs/blog-{en,es}.html`, `docs/blog-post-01-{en,es}.html`), and free diagnostic (`docs/free-ai-audit.html`, `docs/free-ai-audit-en.html`). Values below distinguish **existing CSS** from **recommended defaults** for new or migrated work. The homepage has many later overrides; a selector's computed value can vary by section and viewport. Browser verification of the token pilot remains outstanding.

## Typography

Use Onest for headings, prose and buttons; IBM Plex Mono for navigation, kickers, metadata and progress. Use the following defaults as starting points, adjusting only for the page purpose and checking both languages.

| Role | Recommended default | Existing site examples |
| --- | --- | --- |
| Display heading | Onest 500; `clamp(48px, 6vw, 80px)`; line-height 0.98–1.02; letter-spacing -0.045em | Blog index: `clamp(64px, 6.5vw, 104px)`, 0.96; diagnostic: `clamp(44px, 7vw, 76px)`, 0.98; article: `clamp(48px, 7vw, 68px)`, 0.98. |
| Section heading | Onest 500; `clamp(38px, 4.4vw, 64px)`; line-height 1.02 | Homepage and blog index use that base rule; specific homepage sections override it. |
| Body | Onest 400; 16–18px; line-height 1.5 | Blog detail is 16–18px/1.5; article body is 18px/1.75, changing to 16px/1.7 at 700px and below. |
| Lead | Onest 400; 20–26px; line-height 1.35–1.5 | Blog lead `clamp(20px, 1.45vw, 26px)`/1.36; diagnostic introduction `clamp(18px, 2vw, 22px)`/1.5. |
| Label/navigation | IBM Plex Mono 400–500; 10–13px; line-height 1.3; uppercase with 0.04–0.08em tracking | Desktop header links 10px with 0.04em tracking; diagnostic kicker 12px with 0.08em. |

On the blog index at 900px and below, the title is `clamp(46px, 12vw, 68px)` and the lead is 18px. The article changes its title to `clamp(42px, 12vw, 64px)` at 700px. Do not force headings into a fixed height; allow Spanish and English to wrap. The article uses a 680px body maximum and 24px paragraph spacing; use that as the long-form reading reference rather than the homepage's display scale.

## Color and surfaces

| Purpose | Token | Value | Current use |
| --- | --- | --- | --- |
| Page surface | `--color-surface` | `#F2F4F1` | Homepage, blog, diagnostic background |
| Muted surface | `--color-surface-muted` | `#E6EBE7` | Alternate sections and diagnostic result |
| Primary text | `--color-text` | `#111816` | Body text |
| Muted text | `--color-text-muted` | `#59635F` | Leads, metadata and supporting copy |
| Divider | `--color-border` | `#C8D0CC` | 1px rules and control borders |
| Primary action | `--color-action` | `#165B5F` | Links, buttons and section rules |
| Action hover | `--color-action-hover` | `#10474A` | Primary button hover |
| Text on action | `--color-on-action` | `#F1F5F2` | Language-switch hover |
| Accent | `--color-accent` | `#C7E54A` | Short rules, markers and dark-section accents |
| Error | `--color-error` | `#9B2525` | Diagnostic error text and status border |

The homepage additionally uses `#0B1514` for dark sections and `#B9C6C1` for their muted text. Diagnostic primary buttons use `#fff`; homepage and blog primary links use `#F0F5F2`. Preserve these existing differences until a component migration chooses and verifies a common contrast pairing. Use accent sparingly, for example the article's 64×2px marker, rather than for body text. Check text and focus contrast against each actual background.

## Spacing and layout

**Recommended spacing steps:** 8px for tightly related items, 12–16px inside controls and between related items, 24px between paragraphs or component groups, 32–48px between major groups. These are recurring values, not a claim that every existing margin follows a strict scale.

| Context | Existing dimensions | Guidance |
| --- | --- | --- |
| Header, desktop | Minimum height 64px; horizontal padding `clamp(18px, 5.4vw, 90px)`; link gap 25px | Use the same header dimensions for new full-navigation pages. |
| Header, ≤900px | Minimum height 58px; padding 8px 18px; brand icon 25×25px; 44px switch can make the header taller | Keep the sticky header and ensure anchors clear it. Diagnostic currently retains its 64px header rule. |
| Blog index | Desktop horizontal padding `clamp(48px, 5.4vw, 104px)`; heading grid 7fr/5fr with 54px gap | At ≤900px use a single column and 22px horizontal padding. |
| Article | Outer width `min(100% - 48px, 960px)`; body max 680px; paragraph gap 24px | At ≤700px use 22px side gutters and 16px body text. |
| Diagnostic | Outer max 1180px with 24px side gutters; columns `minmax(0,1fr)` and `minmax(360px,520px)`; gap `clamp(32px,6vw,88px)` | At ≤900px stack columns, use 18px side gutters, max width 680px and 36px vertical padding. |
| Editorial rows | Blog index 68px / 5fr / 5fr / 24px columns, 24px gaps, 1px bottom rule | At ≤900px use 38px / 1fr / 20px, 12px gaps; the description is hidden. |

For reading lists, size each row to its content (grid-auto-rows: auto) rather than sharing equal-height presentation tracks. Align numbered rows at the top, add 16px of top padding to the first row when its opening divider needs more separation, and use one 14px gap between an industry heading and its examples on mobile. Check the first row with longer English and Spanish text as well as later rows.

For a new page, choose the article's 680px reading column for prose or the diagnostic's 1180px container for a two-column task; avoid fixed heights for translated content. The homepage's full-viewport sections and 6vw base gutters are a presentation-specific layout, with many responsive overrides, not a universal container.

## Navigation and component states

At **900px and below**, homepage and blog hide desktop links and expose a `details` menu. The menu is right-aligned, with a width capped by `min(260px, 100vw - 36px)` and 8px 14px internal padding. Homepage and blog place the language switch inside the mobile menu. The diagnostic intentionally has a back link instead of the full menu. Preserve keyboard access, test menu overflow and anchor offsets in both languages, and do not remove the visible focus indicator.

The language-switch pilot uses a 1px current-color border, 2px radius, 7px horizontal padding, 10px Mono label, minimum 44×44px size on desktop and at ≤900px. Its hover is `#165B5F` with `#F1F5F2` text; the homepage's dark/brand header reverses this. Keyboard focus adds a 2px outline with 2px offset, light on dark or brand headers. The 44px size replaces the earlier 39×40px desktop and 36×38px mobile control.

For primary actions, start with teal `#165B5F`, 2px radius and the site's darker `#10474A` hover. Homepage and blog desktop links use 13px vertical and 16px horizontal padding; the diagnostic start button has a 48px minimum height and 12px 18px padding. On keyboard focus use a visible 2px outline with 2–4px offset (diagnostic controls use 2px; homepage/blog CTA links use 4px). On dark backgrounds use a contrasting light outline. Avoid relying on hover alone, and honor reduced-motion preferences.

Diagnostic choice rows use 14px 16px padding and a 1px border; selected rows use a 2px teal border, teal fill and 13px 15px padding to keep their dimensions stable. They retain the native checked input and a 2px focus-within outline. Errors use 14px text, 8px top margin and `#9B2525`; add specific localized text, programmatic association and invalid state where appropriate. The existing diagnostic is a visual baseline, not proof that every error is associated. For disabled controls use native `disabled`, a distinct legible appearance and nearby explanation. The shared stylesheet provides a muted surface, dark text and a not-allowed cursor; explain the prerequisite alongside the control.

## Resolved differences and intentional variants

- Diagnostic action buttons now use a 2px radius in both languages; Spanish previously declared 3px for the action group.
- Homepage and blog primary links use 13px 16px padding on desktop and 12px 14px on mobile. Diagnostic actions retain their 46–48px minimum height for form use.
- The language switch now uses a 44×44px target in both headers. It is inside the mobile menu on both the homepage and blog.
- The homepage's earlier 11px mobile menu declaration is overridden later by 13px text and 13px vertical padding, matching the blog. Keep the later override in mind when consolidating duplicate CSS.
- The shared stylesheet supplies a keyboard-focus fallback and disabled-control appearance on all audited pages. Existing context-specific outlines, including the homepage's dark-section CTA, remain in place.
- Article body remains 18px/1.75 desktop and 16px/1.7 mobile; blog detail remains 16–18px/1.5 and 15px mobile. The article is a long-form reading context. The diagnostic retains its back link and desktop-style header as a focused flow.
## Exceptions, tokens and migration

An exception is appropriate when the task requires a different measure: article paragraphs need the 680px reading column and 1.7–1.75 line-height; diagnostic inputs need 44–48px minimum heights; dark homepage sections need an inverted focus color. Record the reason with the component or change, specify the different values, and check both languages, viewport sizes, keyboard focus and contrast. Do not change a global token to fix a single page.

`docs/assets/design-tokens.css` contains purpose-named color, font, radius and focus tokens plus dimensions used by the language-switch pilot. The shared stylesheet is loaded on the homepage, both blog page types and both diagnostic pages. The language switch consumes shared dimensions and colors; all audited pages receive shared focus and disabled fallbacks. Page-local component CSS remains in place. Next migrate the header and responsive menu, agree primary-button variants, then consolidate diagnostic fields and validation states. Retest each migration rather than assuming source declarations match computed layout.
