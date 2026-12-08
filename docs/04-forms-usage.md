# Using Magna Forms

This page walks through the everyday cycle: create a form, put it on a page, and handle what
comes in.

## 1. Create a form

1. Open **Forms** → **Forms**.
2. Type a name in **New form** (for example `Contact`) and click **Create form**, or press Enter.

A new form starts with three required fields: **Your name** (text), **Email** (email) and
**Message** (textarea). It opens for editing straight away.

## 2. Adjust it

In the editor below the list of forms:

- Change **Submit button** and **Success message** if you want something other than the
  defaults.
- Enter one or more addresses in **Notify (comma-separated emails)** to be emailed about each
  submission.
- Leave **Store submissions in the admin** on to keep submissions in the panel.
- Use **Add field** to add fields, **Remove** to delete one, and edit each field's handle,
  label, type, options and **required** box.

Click **Save form**. A "Form saved" notice confirms it. For field rules see
[Form builder and field types](/docs/forms-builder-and-fields).

## 3. Place it on a page

With Magna Pages installed:

1. Open the page in the page builder.
2. Add a **Form** block.
3. Optionally fill **Heading**, then pick your form in **Form**.
4. Save and publish the page as usual.

See [The form block and site kits](/docs/forms-form-block).

## 4. Handle submissions

- The **Recent form submissions** card on the admin dashboard lists the newest five. Click a
  row to open that form's submissions.
- **Forms** → **Submissions** shows the most recent submissions for one form at a time. Pick the
  form from the **Form** dropdown. Delete a submission with **Delete**.
- Each address on the form's notification list gets an email titled
  `New submission: <form name>`.

See [Submissions](/docs/forms-submissions) and
[Email notifications](/docs/forms-email-notifications).

## Deleting a form

On **Forms** → **Forms**, click **Delete** on the form's row and confirm
("Delete this form and every submission it collected?"). The form's stored submissions are
deleted with it. Any page that still has a Form block pointing at it renders nothing in that
spot instead of an error. Edit those pages to remove the block or pick another form.

## Testing your form

The spam checks reject a submission sent less than two seconds after the page was rendered,
and they do it silently: you see the normal success message, but nothing is stored or emailed.
When testing, wait a few seconds before submitting. See
[Spam protection](/docs/forms-spam-protection).
