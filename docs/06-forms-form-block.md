# The form block and site kits

Magna Forms adds one block to the Magna Pages page builder. This is how a form gets onto a
public page. Magna Pages must be installed.

## The Form block

| Property | Value |
|---|---|
| Block handle | `form` |
| Label | **Form** |
| Category | `site` |

It has two fields:

| Field | Type | Required | Purpose |
|---|---|---|---|
| **Heading** | Text | No | Shown above the form as a level-2 heading |
| **Form** | Select | Yes | Lists every form on the site by name |

The block stores the form's **handle**, not its name, so renaming a form does not break the
pages that use it.

### How it renders

The form renders inside your page through the active theme, as plain HTML that is checked on
the server. Apart from Cloudflare's Turnstile script when captcha is on, the only script it uses
is the one that fetches the visitor's security token (see below). The markup uses these classes, which your theme's CSS can style:

| Class | Element |
|---|---|
| `magna-form` | Wrapper around the whole block |
| `magna-form__heading` | The optional heading |
| `magna-form__form` | The `<form>` element |
| `magna-form__field` and `magna-form__field--{type}` | Each field's wrapper, for example `magna-form__field--email` |
| `magna-form__error` | A validation message under a field or the captcha |
| `magna-form__captcha` | The Turnstile widget's wrapper, when captcha is on |
| `magna-form__submit` | The submit button |
| `magna-form__sent` | The success message (`role="status"`) |

After a successful submission the visitor is sent back to the same page, and the block shows the
form's success message where the form was. If validation fails, they are sent back with their
entries filled in and a message under each field that needs fixing.

### Cached pages

Magna Pages caches public pages for guests. The form is built so that a cached copy is safe to
serve to everyone:

- The page does not contain a CSRF token. The form has an empty token field, and a small script
  from Magna core fills it with the visitor's own token from `GET /_magna/form-token` when they
  focus a field or submit.
- The timing stamp used by the spam check carries no session data, so a cached stamp stays valid.

Changes that alter the form's markup (fields, button text, captcha on or off) reach guests only
once the cached page is replaced. See [Configuration](/docs/forms-configuration) under "Page cache".

### When the form is missing

If the block points at a form that no longer exists, for example because it was deleted, the
block renders nothing. The page shows a gap, never an error.

## Site kits

Magna Pages can export a site to a site kit and apply a kit to another site. Themes can also ship
one as demo content. Magna Forms takes part under the section key **`forms:forms`**.

Because the Form block refers to a form by handle, a kit whose pages use the block also carries
the forms they reference. Applying the kit to another site therefore produces working forms
instead of empty spots.

What travels, per form:

| Travels | Does not travel |
|---|---|
| Handle, name, fields, submit label, success message, store-submissions setting | Submissions |
| | Notification recipients (an export always writes an empty list) |

How a kit is applied:

- Forms are matched by **handle**. A form already on the site is updated, and a missing one is
  created.
- Fields from a kit go through the same rules as the builder. A malformed field is dropped, and
  a row without a handle or name is skipped rather than stopping the whole apply.
- Notification recipients in a kit are used only when the kit **creates** a form. An existing
  form keeps the recipients its administrator set, even if the kit lists none.
- When comparing a site with a kit, recipients are ignored, so a form differs from the kit only
  if its content differs.

### Removing a theme's demo forms

When your Magna core supports removing a theme's demo content, demo forms can be removed with
it. Core only offers forms the site still has exactly as the theme shipped them. Even then, a
form is kept if:

- it has stored submissions (reported as "has submissions"), or
- it has notification recipients (reported as "sends notifications").

On a core without this feature, forms simply stay when demo content is removed.
