# Submission endpoint

This page is for developers. Magna Forms has **no API under `/api/v1`**: it does not register
any delivery or management API routes, so forms and submissions cannot be read through the
headless API. It has one public web route, which the Form block posts to.

## The route

```
POST /forms/{handle}
```

| Property | Value |
|---|---|
| Route name | `forms.submit` |
| Middleware | Laravel's `web` group (session, cookies, CSRF), plus `throttle:10,1` |
| `{handle}` | The form's handle. An unknown handle returns 404 |

## Request fields

The Form block's markup sends these fields. A request must include them to be accepted:

| Field | Purpose |
|---|---|
| `_token` | The visitor's CSRF token. The block fills it from `GET /_magna/form-token`, which returns `{"token": "..."}` for the current session. A request without a valid token is rejected by Laravel's CSRF protection |
| `_ts` | The signed render timestamp the block embeds. Required: a missing or forged value is silently discarded (see below) |
| `website_url` | The honeypot. Must be empty or absent |
| `fields[<handle>]` | One entry per form field, keyed by field handle |
| `cf-turnstile-response` | The Turnstile token. Only needed when a captcha plugin is enabled. The widget adds it itself |

> **Note:** The `_ts` stamp is issued only when the Form block renders. There is no endpoint that
> hands one out. A front end that builds its own form markup without rendering the block cannot
> produce a valid stamp, and its submissions are silently discarded. In practice this route
> serves forms rendered by the Form block, including a block-rendered form that you submit with
> JavaScript.

## Responses

The response depends on whether the request asks for JSON (for example with an
`Accept: application/json` header).

### JSON requests

The body always has the same shape:

```json
{
    "ok": true,
    "errors": {},
    "message": "Thanks — we got your message."
}
```

| Outcome | Status | Body |
|---|---|---|
| Accepted | 200 | `ok: true`, `message` = the form's success message |
| Caught by honeypot or timing check | 200 | Identical to accepted. Nothing is stored or emailed |
| Field validation failed | 422 | `ok: false`, `errors` keyed `fields.<handle>`, `message`: "Please check the highlighted fields." |
| Captcha refused | 422 | `ok: false`, `errors` keyed `cf-turnstile-response`, `message`: "Please confirm you are not a robot and try again." |
| Unknown form handle | 404 | |
| Rate limit exceeded | 429 | |

Each entry in `errors` is a list of messages, for example:

```json
{
    "ok": false,
    "errors": {
        "fields.email": ["The email field must be a valid email address."]
    },
    "message": "Please check the highlighted fields."
}
```

### Plain form posts

- On success, the visitor is redirected back to the page they came from, with the success
  message flashed to the session. The Form block shows that message instead of the form.
- On a validation or captcha failure, the visitor is redirected back with their input and the
  errors, which the block shows under the matching fields.

## Validation

Rules come only from the form's declared fields. Keys that no field declares are ignored and
never stored. The rules per type are listed in
[Form builder and field types](/docs/forms-builder-and-fields).
