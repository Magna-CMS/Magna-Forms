# Email notifications

Each form can email a list of people every time it receives a submission.

## Setting recipients

On **Forms** → **Forms**, edit the form and fill **Notify (comma-separated emails)**, for example:

```
office@example.com, sales@example.com
```

Click **Save form**. Entries that are not valid email addresses are dropped when you save. Leave
the field empty to send no emails.

Recipients are set per form. There is no site-wide default recipient.

## When an email is sent

One email per recipient is sent for every submission that passes the spam checks, validation and
captcha (when enabled). Submissions caught by the honeypot or timing check never trigger an email.

Emails are sent whether or not **Store submissions in the admin** is on. With storage off, the
email is the only record of the submission.

## What the email contains

| Part | Content |
|---|---|
| Subject | `New submission: <form name>` |
| Body | "A new submission arrived for **<form name>**.", then a table with one row per field: the field handle and the submitted value |

All values are escaped, so a visitor's input can never turn into markup or links in the email.
The email uses the field **handles** (for example `email`, `message`), not the labels. Checkbox
values appear as `yes` or `no`.

The plugin does not set a reply-to address. To answer a visitor, copy their address from the
email body.

The email template is part of the plugin. There is no setting to change its wording.

## Mail delivery

Emails go through Magna's mailer. Configure it under **System** → **Mail Settings**: choose the
**Mail driver**, fill in its credentials, set the **From address** and **From name**, and use
**Send test email** to confirm delivery.

Emails are sent immediately, during the visitor's request. No queue worker or cron job is
needed.

## When sending fails

A mail failure never costs you the submission and never shows the visitor an error:

- When storage is on, the submission is saved **before** any email is attempted.
- A failed send is caught and written to the application's error log. The visitor still sees
  the success message, and the remaining recipients are still tried.

If notifications stop arriving, check the application log and **Mail Settings**. When storage is
on, the submissions are still on the **Submissions** screen.

## Site kits and recipients

Notification addresses are treated as data that belongs to each site. They are not exported into
site kits, and applying a kit never changes the recipients of a form that already exists. See
[The form block and site kits](/docs/forms-form-block).
