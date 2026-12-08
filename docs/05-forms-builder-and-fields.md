# Form builder and field types

The **Forms** → **Forms** screen lists every form with its name, handle and number of stored
submissions, with **Edit** and **Delete** on each row. Above the list, **New form** and
**Create form** add a form. Clicking **Edit** opens the editor below the list.

## Form handles

Every form has a handle: a lowercase identifier made from its name when you create it, with
spaces and punctuation turned into underscores. For example, `Contact us` becomes `contact_us`.

- The handle identifies the form everywhere: the Form block stores it, the submit URL is
  `/forms/{handle}`, and site kits match forms by it.
- It cannot be changed in the panel. Renaming the form later does not change it.
- Two forms cannot share a handle. Creating a form whose name gives an existing handle fails
  with "A form with that name already exists."

## Fields

Each field row has five inputs:

| Input | Meaning |
|---|---|
| handle | The field's identifier. It is the key the value is stored under and is shown next to the value in the submissions screen and in emails |
| Label | The text shown to visitors next to the input |
| type | One of the eight field types below |
| select options, comma-separated | The choices for a `select` field. Ignored for other types |
| required | Whether the visitor must fill it in |

**Remove** deletes a row and **Add field** adds an empty one. Changes apply when you click
**Save form**.

### Rules for field handles

A field handle must start with a lowercase letter and contain only lowercase letters, digits
and underscores, up to 40 characters (for example `name`, `phone_2`, `company_size`).

> **Note:** When you save, any row with a missing or invalid handle, or an unknown type, is
> dropped without a warning. If a field disappears after saving, check its handle.

If you leave a label empty, the handle is used as the label.

Give each field its own handle. Values are stored by handle, so two fields with the same handle
would share one value.

## Field types

The builder offers exactly these eight types. Each renders as the matching HTML input, and its
server-side validation comes from the type:

| Type | Renders as | Validation |
|---|---|---|
| `text` | Text input | Text, at most 255 characters |
| `email` | Email input | A valid email address (RFC), at most 255 characters |
| `tel` | Telephone input | Text, at most 40 characters |
| `url` | URL input | A valid URL, at most 2048 characters |
| `number` | Number input | Numeric |
| `textarea` | Multi-line text area | Text, at most 5000 characters |
| `select` | Dropdown with an empty `—` first choice, then your options | At most 255 characters, and must be one of the field's options when options are set |
| `checkbox` | Single checkbox | When required, it must be ticked. When optional, it may be left unticked |

Required fields are marked with an asterisk and carry the browser's `required` attribute.
The server checks them again either way.

Notes on specific types:

- **select:** options are entered as one comma-separated list. Surrounding spaces are trimmed and
  empty entries dropped. A visitor can only submit one of the listed options. Because options are
  split on commas, an option cannot itself contain a comma.
- **checkbox:** the stored value is `yes` or `no`.
- **number:** the value is stored as text, exactly as submitted.

## What is stored

Only fields declared on the form are kept. Anything else in a submission, such as an extra input
added to the page, is ignored. Values are stored as plain text under each field's handle.

Validation errors are shown under the field that failed, using the field's label in the message.
The visitor's other entries are kept so they can correct the field and resubmit.

## Changing a form that already has submissions

Stored submissions keep the values they were sent with. If you rename a field's handle, older
submissions still show the old handle. Removing a field does not remove its values from older
submissions.
