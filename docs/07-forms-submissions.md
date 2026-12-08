# Submissions

A submission is stored when it passes the spam checks and validation, and only if the form has
**Store submissions in the admin** turned on. Reading submissions needs the `forms.submissions`
permission.

## The Submissions screen

Open **Forms** → **Submissions**.

- Choose a form from the **Form** dropdown. The first form alphabetically is shown by default.
- The screen lists that form's **200 most recent** submissions, newest first. Older ones are
  still stored but are not shown here.
- Each submission shows when it arrived (for example "3 hours ago"), then every stored value
  next to its field handle.
- **Delete** removes a submission after you confirm ("Delete this submission?").

The selected form is kept in the address as `?form=<handle>`, so you can bookmark or share a
link to one form's submissions.

Submissions cannot be edited. Deleting is the only change you can make, so what you see is
exactly what was sent.

If no submissions exist for the chosen form, the screen says "Nothing submitted yet."

## The dashboard card

The admin dashboard shows a **Recent form submissions** card to anyone with the
`forms.submissions` permission. It lists:

- the five newest submissions across all forms, each with the form's name, a short preview and
  how long ago it arrived (hover for the exact date and time),
- a badge with the total number of stored submissions, and
- a **View all** link to the Submissions screen.

The preview is the first text-like value the visitor filled in (text, textarea, email, tel or
url field, in the form's field order), cut to about 80 characters. Clicking a row opens the
Submissions screen for that form.

## What is stored with a submission

| Stored | Details |
|---|---|
| Field values | Only fields declared on the form, as plain text under each field's handle. Checkboxes are stored as `yes` or `no` |
| Time received | Shown on the Submissions screen and the dashboard card |
| Hashed IP address | A keyed hash (HMAC-SHA256 with the application key) of the visitor's IP, not the address itself. It is not shown in the panel |

## Export

There is no export feature. Submissions can be read in the panel, received by email
(see [Email notifications](/docs/forms-email-notifications)), or copied from the
`forms_submissions` table by someone with database access.

## Retention and deletion

There is no automatic retention period or clean-up task. A stored submission stays until:

- you delete it on the Submissions screen,
- you delete its form (all of that form's submissions are deleted with it), or
- the plugin is **purged** from the **Plugins** page, which drops its tables. A normal
  **Uninstall** keeps them. See [Installation](/docs/forms-installation).

If your privacy obligations require a retention limit, delete old submissions yourself on a
schedule that suits you.

## Forms that do not store submissions

With **Store submissions in the admin** turned off, accepted submissions are emailed to the
notification addresses but never written to the database. They do not appear on the Submissions
screen or the dashboard card.
