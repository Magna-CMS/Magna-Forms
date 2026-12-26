# Changelog

All notable changes to Magna Forms are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.4.2] - 2026-12-26

### Security

- Public form submissions are now throttled per visitor, and run through the captcha
  surface when a captcha plugin is enabled.
- Submission management actions authorize against the `forms.submissions` permission on
  every route rather than relying on the page being hidden.
- Optional retention: set how long submissions are kept and the new `forms:prune` command
  deletes anything older. Retention is off by default, so nothing is removed unless
  you opt in.
- Re-encoded a stray windows-1252 byte in the forms index view as UTF-8.

## [0.4.1] - 2026-11-29

### Added

- **Recent form submissions on the dashboard.** Submissions used to show only under
  Forms → Submissions, so a message sat unseen until someone went looking. A dashboard card
  now lists the newest five, each with its form, the first thing the visitor typed and how
  long ago it arrived, with the total as a badge and a "View all" link. Each row opens that
  form's submissions. The card is shown only to people with the `forms.submissions`
  permission, since a visitor's message is personal data.
- The Submissions page keeps the chosen form in the URL (`?form=<handle>`), so it can be
  linked to directly.

## [0.4.0] - 2026-11-21

### Added

- **Cloudflare Turnstile on public form submissions.** Forms registers the captcha surface
  `magna-forms-submit` ("Public form submissions", public/Portal keypair). Once a captcha
  plugin such as Magna Defence is enabled with a public site key, the form block renders the
  Turnstile widget (with `data-action="magna-forms-submit"`, which the provider checks), loads
  Cloudflare's script once per page, and a submission without a valid token is refused like any
  other validation error: 422 JSON, or a redirect back with the message under the widget. The
  token is checked only after the fields pass, so a mistyped email never spends it. Until then
  nothing changes: no widget, no script, no token asked for. The honeypot and the signed timing
  check still run first and stay quiet.

### Changed

- **Notification recipients are environment data, like submissions.** A site kit seeds
  `notify_emails` only on a form it creates; it never changes an existing form's recipients,
  even when the kit row lists none, so a theme update no longer wipes the addresses an admin
  set. Exports always write an empty list, so a site's real addresses never travel into a kit,
  and recipients no longer count as a difference between a site and its kit.
- Removing a theme's demo content keeps a demo form that sends notifications ("sends
  notifications"), since recipients are no longer compared with the kit.

### Upgrade notes

- Pages caches public pages for guests. After enabling captcha (or changing its keys), flush the
  page cache, or cached pages keep serving forms without the widget and their submissions fail.

## [0.3.0] - 2026-11-19

Removing demo forms needs Magna 1.7.4 and plugin SDK 1.9.0.

### Added

- **Demo forms leave with their theme's demo content.** With a plugin SDK that defines
  `RemovesSiteKitRows`, the `forms:forms` section can remove the forms a theme's demo
  brought, when the site still has them exactly as shipped. A form that has submissions
  always stays. On an older SDK nothing changes.

## [0.2.0] - 2026-10-21

Requires Magna 1.6.2 or later.

### Fixed

- **Forms submit from cached pages.** Magna Pages caches public pages for guests, and the form block
  rendered the CSRF token of whichever visitor's page was cached. Every later guest posted a token
  their own session never issued, so the submission failed with a 419 (on any browser that does not
  send `Sec-Fetch-Site: same-origin`), and the first visitor's token was served to everyone. The
  form now renders an empty token field and fills it with the visitor's own token from
  `GET /_magna/form-token` when they focus or submit the form.

### Added

- **Forms travel in the site kit** under the `forms:forms` section. The form block selects a form by
  handle, so a kit whose pages use the block now carries the forms they reference instead of
  applying cleanly and rendering a gap. Forms are upserted by handle and their fields are normalised
  on the way in and out; submissions never travel.

### Changed

- The signed render timestamp that drives the timing trap is now core's shared signed form
  timestamp. Stamps issued by earlier versions, including ones already stored in cached pages, keep
  passing.
- Requires `magna-cms/plugin-sdk` ^1.7, for the site-kit section contract.

## [0.1.1] - 2026-10-13

Requires Magna 1.4.8 or later.

### Changed

- The manifest's compatibility floor is the core version this release was tested on (1.4.8),
  replacing the open `^1.0`.
- A README that says what the plugin is and how to install it.

## [0.1.0] - 2026-10-13

First release: a form builder in the admin, the `form` page-builder block, and a submissions inbox,
with a honeypot and a signed timing trap against spam and email notification of each submission.
