# Magna Forms overview

Magna Forms (`magna-cms/forms`) adds forms to a Magna CMS site. You build a form in the admin
panel, place it on a page with the **Form** block, and read what visitors send in the panel or by
email.

The current published version is listed in the plugin catalog in your admin panel (**Plugins** →
**Add New Plugin**).

## What it does

- **Form builder.** Create a form, give it typed fields, and set its submit-button text, success
  message, notification addresses and whether submissions are stored. See
  [Form builder and field types](/docs/forms-builder-and-fields).
- **Form block.** A `form` block for the Magna Pages page builder. Pick a form by name and it
  renders on the page through your active theme. See
  [The form block and site kits](/docs/forms-form-block).
- **Submissions inbox.** Read and delete submissions per form, plus a **Recent form submissions**
  card on the admin dashboard. See [Submissions](/docs/forms-submissions).
- **Spam protection.** A hidden honeypot field, a signed timing check and a per-IP rate limit
  always run. A Cloudflare Turnstile challenge is added when a captcha plugin is enabled. See
  [Spam protection](/docs/forms-spam-protection).
- **Email notifications.** Every address on a form's notification list receives one email per
  accepted submission. See [Email notifications](/docs/forms-email-notifications).
- **Site kits.** Forms are carried in Magna Pages site kits, so a page that uses the form block
  arrives with the form it needs.

## What it does not do

- It has no API under `/api/v1`. The only public endpoint is the submit URL
  `POST /forms/{handle}` used by the form block. See
  [Submission endpoint](/docs/forms-submission-endpoint).
- It has no export of submissions and no automatic retention or clean-up. Submissions stay until
  you delete them.
- Submissions cannot be edited in the panel. You can only read and delete them.
- It does not render forms on its own. Placing a form on a page needs Magna Pages.

## Requirements

- Magna CMS core 1.x and PHP 8.3 or newer. The catalog only offers the plugin to sites whose
  core version it supports.
- [Magna Pages](/docs/pages-overview) to place forms on pages. The form builder, submissions
  inbox and dashboard card work without it.
- Working outgoing mail if you want email notifications (**System** → **Mail Settings**).

## Pages in this guide

1. [Overview](/docs/forms-overview) (this page)
2. [Installation](/docs/forms-installation)
3. [Configuration](/docs/forms-configuration)
4. [Usage](/docs/forms-usage)
5. [Form builder and field types](/docs/forms-builder-and-fields)
6. [The form block and site kits](/docs/forms-form-block)
7. [Submissions](/docs/forms-submissions)
8. [Spam protection](/docs/forms-spam-protection)
9. [Email notifications](/docs/forms-email-notifications)
10. [Submission endpoint](/docs/forms-submission-endpoint)
