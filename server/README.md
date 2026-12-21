# Free-audit P3 delivery

The static questionnaire remains in `docs/`; this directory contains the PHP
delivery implementation and private configuration examples.

## Hosting

`docs/` may be deployed to static hosting. BanaHosting must expose the PHP
endpoint at a separate PHP-capable URL or document root.

Recommended deployment shape:

- Static files: `leftright.systems` / GitHub Pages
- PHP endpoint: `https://api.leftright.systems/free-audit.php`
- Private PHP config: outside `DOCUMENT_ROOT`
- Private runtime:
  `/var/www/private/leftright-free-audit/log/delivery.log.jsonl`
  `/var/www/private/leftright-free-audit/log/duplicates.log.jsonl`
  `/var/www/private/leftright-free-audit/locks/`
  `/var/www/private/leftright-free-audit/rate/`

Do not place the PHP endpoint, config or runtime files under `docs/`.

## Configuration

Copy `server/config/free-audit.env.example` to a private environment file or
set it through the BanaHosting control panel.

Required values:

- `FREE_AUDIT_PRIVATE_CONFIG`
- `FREE_AUDIT_PRIVATE_DIR`
- `FREE_AUDIT_ALLOWED_ORIGINS`
- `FREE_AUDIT_SMTP_HOST`
- `FREE_AUDIT_SMTP_PORT`
- `FREE_AUDIT_SMTP_ENCRYPTION`
- `FREE_AUDIT_SMTP_USERNAME`
- `FREE_AUDIT_SMTP_PASSWORD`

If a private PHP config is used, copy
`server/config/free-audit.config.example.php` outside `DOCUMENT_ROOT`, fill
real values locally and set `FREE_AUDIT_PRIVATE_CONFIG` to that absolute path.
Never commit credentials or a populated config.

## CORS

Configure the real public endpoint origin in `FREE_AUDIT_ALLOWED_ORIGINS`.
The exact allowlist should include:

- `https://leftright.systems`
- `https://www.leftright.systems`

Local preview origins may be present only during development.

Set `data-submission-endpoint` in both questionnaire pages under `docs/`
to the real public HTTPS endpoint after deployment:

```html
<body data-submission-endpoint="https://api.example.invalid/free-audit.php">
```

No endpoint URL is committed as active configuration.

## Mock verification

Run the local mock endpoint:

```sh
npm run serve:free-audit-mock
```

It listens on `http://127.0.0.1:8091/free-audit.php`. Control its mock outcome
with the `x-free-audit-test-status` request header:

- `accepted`
- `confirmed_failed`
- `uncertain`

Run browserless contract tests:

```sh
npm run test:free-audit-p3
```

Mock tests verify:

- Spanish and English payload shapes
- accepted, confirmed-failure and uncertain responses
- duplicate request behavior
- malformed and missing fields
- retry-safe request IDs

Mock delivery does not use SMTP.

## Live SMTP verification

Before live deployment:

1. Add private SMTP credentials outside Git.
2. Set `FREE_AUDIT_SMTP_MOCK=0`.
3. Test accepted and rejected SMTP paths with a controlled test address.
4. Verify From, To, Reply-To and subject.
5. Verify request ID appears in the subject and body.
6. Verify the private log contains no email address, answer or credential.
7. Verify `accepted`, `confirmed_failed` and `uncertain` outcomes.

Do not send live email until account credentials and the endpoint are deployed
and configured explicitly.

## Reconciliation

Use the request ID to reconcile the inbox and the private delivery log:

- `accepted`: provider accepted the SMTP DATA phase. Do not blind resend.
- `confirmed_failed`: retry is allowed only with the same request ID.
- `uncertain`: outcome could not be confirmed. Do not blind resend. Check the
  SMTP/server evidence and inbox before deciding whether to mark the request
  manually.

Reconciliation records:

- delivery log
- duplicate log
- inbox subject
- SMTP provider evidence
- same request ID
