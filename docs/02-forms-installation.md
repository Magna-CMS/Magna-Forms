# Installing Magna Forms

## Install from the admin panel

You do not need a terminal.

1. In the admin panel, open **Plugins** (in the **System** group).
2. Switch to the **Add New Plugin** tab. It lists the official plugin catalog.
3. Find **Magna Forms** and click **Install**.

The install runs in the background and its progress is shown on the page. When it finishes, the
plugin is enabled and its database tables are created. No artisan command is needed.

If you later disable the plugin, you can enable it again from the **Installed Plugins** tab with
**Enable**.

Enabling the plugin creates two tables:

| Table | Holds |
|---|---|
| `forms_forms` | Each form's name, handle, fields and settings |
| `forms_submissions` | Stored submissions, one row each |

## Install Magna Pages to place forms on pages

The form block is rendered by Magna Pages. Without it you can still build forms and read
submissions, but there is nowhere to put a form on the public site. See
[Magna Pages overview](/docs/pages-overview).

## Permissions

Magna Forms declares two permissions. Grant them to roles under **Access** → **Roles**: open a
role and tick them in its **Permissions** list. A role marked **Super admin** has every
permission.

| Permission | Grants |
|---|---|
| `forms.manage` | The **Forms** screen: create, edit and delete forms |
| `forms.submissions` | The **Submissions** screen (read and delete submissions) and the **Recent form submissions** dashboard card |

The two are independent. Someone who builds forms does not automatically see what visitors sent,
and the reverse. Submissions can contain personal data, so grant `forms.submissions` only to
people who should read it.

Deleting a form also deletes its submissions, so `forms.manage` alone is enough to remove
submissions that way.

## Uninstall and purge

Both actions are on the **Installed Plugins** tab of the **Plugins** page.

- **Uninstall** removes the plugin's files. Its tables and their data are kept, so reinstalling
  picks your forms and submissions up again.
- **Purge** removes the plugin's files and drops both tables (`forms_forms` and
  `forms_submissions`) with all their data. This cannot be undone.

There is no built-in export of submissions. Before purging, copy anything you need from the
**Submissions** screen or take a database backup.
