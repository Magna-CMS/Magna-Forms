# Spam protection

Every submission to `POST /forms/{handle}` goes through the checks below, in this order. The
first three are always on. The captcha is added only when a captcha plugin is enabled.

| Order | Check | Always on | What a failing request gets |
|---|---|---|---|
| 1 | Rate limit | Yes | HTTP 429 Too Many Requests |
| 2 | Honeypot field | Yes | The normal success response. Nothing is stored or emailed |
| 3 | Signed timing check | Yes | The normal success response. Nothing is stored or emailed |
| 4 | Field validation | Yes | Validation errors |
| 5 | Cloudflare Turnstile | Only with a captcha plugin | A validation error |

Every submission also needs a valid CSRF token, like any other form on the site (see
[Submission endpoint](/docs/forms-submission-endpoint)).

## Rate limit

The submit route allows **10 requests per minute** per client: per IP address for visitors, or
per account for someone signed in. Further requests in that minute are refused with HTTP 429.

## Honeypot

The form includes a text field named `website_url`, labelled "Leave this empty". It is moved off
screen and hidden from screen readers, so people never see it, but simple bots fill in every
field they find. A submission with anything in this field is treated as automated.

## Signed timing check

When the block renders, it embeds a timestamp in a hidden `_ts` field, signed with your
application key. On submit:

- a missing, malformed or forged stamp is treated as automated, and
- a submission arriving **less than 2 seconds** after the stamp was issued is treated as
  automated.

There is no maximum age, so a form on a page that has been cached for a long time still passes.

## Why the first two checks fail silently

A caught submission receives exactly the success message a real visitor would see. A bot that
cannot tell which check it tripped cannot easily adapt to get past it. The cost is that a person
who submits within 2 seconds of the page loading also sees "success" while nothing is saved.
Keep this in mind when testing.

## Cloudflare Turnstile (optional)

Magna Forms registers the captcha surface **Public form submissions** (key `magna-forms-submit`,
group **Magna Forms**, public "Portal" keypair). It does not include a captcha itself. The
challenge comes from a captcha plugin that implements Magna's captcha provider with Cloudflare
Turnstile.

When that plugin has captcha enabled and a public (Portal) site key set:

- each form shows the Turnstile widget above the submit button and loads Cloudflare's Turnstile
  script once per page,
- every submission's token is passed to the captcha plugin for the `magna-forms-submit`
  surface. If the plugin rejects it, the submission is refused with the validation error
  "Verification failed. Please try again." under the widget, and the overall message "Please
  confirm you are not a robot and try again.",
- the token is checked only **after** all fields are valid, so a visitor who mistyped their
  email does not use up their token.

Whether a token is accepted is decided by the captcha plugin, including whether the **Public form
submissions** surface is challenged at all, which hostnames are allowed, and what happens when
Cloudflare cannot be reached. Make sure the surface is switched on in the plugin if you want
submissions to be checked. Check its own settings and
documentation.

Without a captcha plugin, or with captcha turned off, no widget is shown, no script is loaded and
no token is required.

> **Note:** Magna Pages caches public pages for guests. After turning captcha on or changing its
> keys, flush the page cache (saving **Site** → **Site settings** in Magna Pages does this).
> Otherwise cached pages keep serving forms without the widget, and their submissions fail.

## What is not included

There is no IP blocklist, keyword filter or manual spam queue in Magna Forms. Submissions that
get through the checks above are stored and emailed like any other.
