# Configuring Magna Forms

Magna Forms has no site-wide settings page of its own. Everything you configure is either a
setting on an individual form, or a core or companion-plugin setting that Forms relies on.

## Per-form settings

Open **Forms** → **Forms**, click **Edit** on a form, change the settings, and click
**Save form**. Nothing is saved until you click **Save form**.

| Setting | What it controls | If left empty |
|---|---|---|
| **Name** | The form's display name: shown in the block's form picker, the submissions screen, the dashboard card and the email subject | The previous name is kept |
| **Submit button** | The text on the form's submit button | `Send` |
| **Success message** | The message a visitor sees after a successful submission | `Thanks — we got your message.` |
| **Notify (comma-separated emails)** | Who receives an email for each submission | No emails are sent |
| **Store submissions in the admin** | Whether accepted submissions are saved for the **Submissions** screen | On for new forms |

Notes:

- **Notify** accepts several addresses separated by commas. Anything that is not a valid email
  address is dropped when you save.
- With **Store submissions in the admin** turned off, submissions are only emailed. If the form
  also has no notification addresses, accepted submissions are not kept anywhere.
- The form's **handle** is set once, from the name, when the form is created. Renaming a form
  later changes only its display name, so pages that use the form keep working.

The fields themselves are covered in [Form builder and field types](/docs/forms-builder-and-fields).

## Outgoing mail

Notification emails are sent through Magna's mailer, configured under **System** →
**Mail Settings**. Set the mail driver and the **From address** / **From name** there, and use
the **Send test email** button on that page to confirm delivery. Emails are sent immediately during the
visitor's submission, not through a queue. See
[Email notifications](/docs/forms-email-notifications).

## Captcha (optional)

Forms registers a captcha surface named **Public form submissions** (key `magna-forms-submit`)
in the **Magna Forms** group, using the public ("Portal") keypair. Forms has no captcha settings
of its own. A captcha plugin that provides Cloudflare Turnstile lists this surface, and once it
is enabled with a public site key, every form shows the Turnstile widget. Without such a plugin,
nothing changes. See [Spam protection](/docs/forms-spam-protection).

## Page cache

Magna Pages caches public pages for guests. A form placed on a cached page stays safe to submit:
it fetches each visitor's own CSRF token when they use it. But changes that alter the form's
markup, such as turning captcha on or changing its keys, only reach visitors once the cached
copy is replaced. Flush the page cache after such a change. Saving **Site** → **Site settings**
in Magna Pages flushes it.

Saving a form in Magna Forms does not flush the page cache. If a changed form still shows its
old fields or button text to guests, flush the cache the same way.
