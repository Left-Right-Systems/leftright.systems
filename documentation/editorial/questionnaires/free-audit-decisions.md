# Free audit questionnaire decisions

Approved content direction · 15 December 2026 · P0 implemented on feature/free-audit-questionnaire

The first question is **“¿Qué tarea querés mejorar?” / “What task would you like to improve?”** Ask the visitor to name the task before asking about AI. This keeps the conversation grounded in their work and helps avoid framing the problem around a tool.

## Bilingual question order

| Step | Español | English | Behavior |
|---|---|---|---|
| 1 | ¿Qué tarea querés mejorar? | What task would you like to improve? | Required short text. Examples may fill an editable answer. |
| 2 | ¿Qué te gustaría mejorar primero? | What would you like to improve first? | Required multiple-choice question. Speed, manual work, errors, more cases, or other. Ask for a brief description if they choose other. |
| 3 | ¿Cómo resuelve hoy tu equipo un caso típico? | How does your team handle a typical case today? | Required text. Prompt for what starts the task, what the team checks and what counts as done. Ask for a sanitized example. |
| 4 | ¿Qué suele cambiar de un caso a otro? | What usually changes from one case to the next? | Required single choice with an uncertainty option. If unsure, offer one optional question about a difficult case. |
| 5 | ¿Ya usan IA en alguna parte de esta tarea? | Do you already use AI for any part of this task? | Optional. Yes, testing, tried and stopped, no, think it can be handled without AI, not sure, or skip. |
| 6 | ¿Qué herramienta usaron, en qué paso y qué quedó pendiente? | Which tool did you use, at what step, and what did it leave unresolved? | Optional follow-up only for yes, testing, or tried and stopped. |
| 6 | ¿Qué herramientas usan y qué pasos necesitan aprobación? | What tools do you use and which steps need approval? | Optional merged question. Tools and approval requirements may remain unknown. |
| After the result | ¿Querés que revisemos tu caso? | Would you like us to review your case? | Optional. Default to No; ask for a valid reply email only if they choose Yes. |

Use one question at a time. Keep suggestions as editable examples. Radio controls provide the choices for single-choice questions. Start with “Algunas tareas se resuelven mejor con reglas simples o con un cambio en el proceso” / “Some tasks are easier to improve with simple rules or a change to the process.”

## Branching and preliminary result

- After “No” or “Creemos que se puede resolver sin IA,” offer **Seguir con esta tarea / Continue with this task** or **Revisar otra tarea / Choose another task**. Continue toward the result on the default path. If they switch, return to question 1 and clear answers derived from the previous task. Ask about AI again only after they describe the new task.
- Skip or uncertainty about AI use continues through the ordinary flow. Keep skipped information unknown.
- Mostly stable steps can suggest rules or a conventional integration. Stable steps with an interpretation problem can suggest testing that one step. Investigation-heavy work calls for comparing a typical case with an exception before suggesting an agent. Unknown variability calls for more evidence. Preserve approval requirements in the recommendation.
- Consider current or prior AI use and what remains unresolved. A stated preference for an approach without AI should guide the options considered. Ground the preliminary result in the workflow. Both languages show the same finding, what to verify and one measure to try.

## Direct submission decision

Show the preliminary result before requesting contact details. If the visitor requests review, let them preview the answers, collect a reply email, and send the answers directly to `info@leftright.systems` using a server-side endpoint or hosted form handler. Use the site's verified sender and the validated visitor email as Reply-To. Confirm receipt after the submission is accepted. Retain the answers on failure and offer retry. Include a notice about sensitive information. Decide the provider and retention policy before shipping. No CRM is required for this flow.

The current bilingual proof of concept still prepares a mailto draft. This document records the approved target behavior. Preserve `noindex,nofollow,noarchive` and the ordinary HTML fallback during implementation.

## P3 implementation boundary

P3 uses `server/php/free-audit.php` only as a PHP-capable hosted endpoint. It
is not expected to run in the static `docs/` deployment. The public endpoint
URL placeholder is `https://api.leftright.systems/free-audit.php`; the HTML
attribute `data-submission-endpoint` remains empty until a real hosted URL is
approved and configured.

The endpoint uses exact allowed origins, JSON and payload-size limits,
normalized allowed fields and values, an IP rate limit, request-ID
idempotency, private delivery and duplicate logs, and native authenticated
SMTP with STARTTLS or SMTP over TLS. The private PHP config or environment
variables hold SMTP credentials outside the public web root. Config examples
contain placeholders only.

The browser creates one request ID per browser session and reuses it for
endpoint retries. Success is shown only after an `accepted` JSON response.
Confirmed SMTP failures allow retry with the same ID. Ambiguous network or
`uncertain` outcomes disable blind resend and preserve the answers, copy text
and mailto fallback.

Private runtime paths should be outside `DOCUMENT_ROOT`, such as
`/var/www/private/leftright-free-audit/`. Delivery logs contain only request
ID, UTC timestamp, language, source page and status. Duplicate logs record
`duplicate_no_resend` or payload mismatch without answers or email.

Reconciliation:

- `accepted`: do not resend; reconcile only if provider records are needed.
- `confirmed_failed`: safe to retry once with the same request ID.
- `uncertain`: search the SMTP/provider and mailbox evidence using the request
  ID in the subject; do not resend blindly or mark accepted without evidence.
- Duplicate and mismatch attempts are logged and rejected.

Use `FREE_AUDIT_SMTP_MOCK=1` with
`FREE_AUDIT_SMTP_MOCK_RESULT=accepted|confirmed_failed|uncertain` for local
mock tests. Mock mode must be disabled before live delivery.

## Evidence and measurement

Earlier questions can frame later answers. Relevant branches and a short core flow reduce the number of questions each visitor must answer. Completion rates for this particular questionnaire still need measurement. Track first answer, workflow description, result shown, and review sent separately for each language. [Pew Research Center](https://www.pewresearch.org/writing-survey-questions/) · [GOV.UK Forms routes](https://www.forms.service.gov.uk/about/using-routes) · [Cochrane questionnaire review](https://www.cochrane.org/evidence/MR000008/how-can-response-postal-or-web-questionnaires-be-increased)

## P2 implementation boundary

The workflow and difficult-case stages may collect optional evidence text,
evidence source and unresolved/unknown indicators. Evidence is presented in
the preview and can leave the device only through a visitor-controlled mailto
draft or an explicitly configured endpoint.

Analytics hooks are privacy-safe: they may record start, first answer, workflow
completion, branch selection, result completion and review sent, but must not
include free-text answers. Public indexing/navigation and CRM/database provider
or richer server-side evidence storage remain external decisions.

## Questionnaire UX and research decisions

### Navigation and progress

- Do not include a full site menu in the hidden questionnaire. It should be a
  focused task, not a browsing page.
- Keep the LeftRight Systems brand and a clear text Back-to-site link. This is
  a safe exit without exposing the hidden page in the site navigation.
- Ask one question per screen or use the same staged-disclosure pattern so the
  process stays understandable and less overwhelming.
- Show a clear step number and the current question; keep Back and Continue
  controls consistent across steps.
- Use 7 for the core question count. Conditional AI-tool, difficult-case and
  task-switch screens remain follow-ups and do not inflate the core total.

### Choice and input design

- Keep mutually exclusive answers as visible radio choices in a vertical list.
- Use checkboxes for improvement priority because the visitor may select more
  than one goal. Use radio choices for review consent because it has one
  answer. Checkboxes also apply to independent secondary states such as
  evidence unresolved or evidence unknown.
- Default review consent to No. It says explicitly that no email will be asked.
  The Yes option asks for a new email and case review.
- Use full-width choice cards with the brand 2px radius and clear selected
  state.
- Text fields remain editable and suggestions are examples, not submitted
  answers.
- Only show secondary evidence questions when they are relevant to the
  visitor's answers.
- Keep one primary action per step. The primary action should be right-aligned;
  Back should remain left-aligned.

### Brand treatment

- Use the existing 2px radius, neutral border, green and lime accent system,
  IBM Plex Mono labels and Onest text.
- Avoid rounded-pill controls, oversized shell radii and decorative shadows.
- Keep the left-column scenario titles in a stable label rail so green labels
  do not wrap beneath the number and compete with the description.

### Research basis

- [Nielsen Norman Group: Wizards](https://www.nngroup.com/articles/wizards/)
  recommends staged disclosure, a clear mental model, current-step context and
  usable Back/Continue patterns.
- [Nielsen Norman Group: Progressive Disclosure](https://www.nngroup.com/articles/progressive-disclosure/)
  recommends deferring secondary options and making the next level obvious.
- [GOV.UK Question Pages](https://design-system.service.gov.uk/patterns/question-pages/)
  recommends one question per page, one explicit primary action, a Back link,
  optional labels and uncertainty options.
- [Nielsen Norman Group: Checkboxes vs. Radio Buttons](https://www.nngroup.com/articles/checkboxes-vs-radio-buttons/)
  recommends radio buttons for mutually exclusive choices, vertical layout and
  an explicit neutral/other choice when needed.
