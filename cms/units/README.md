# Units

[Русская версия](README.ru.md) · [Eleanor CMS](../../README.md)

A unit implements a site feature. The same unit can serve a public section, add pages to the admin panel, run background tasks and provide commands for the terminal.

## Loading a unit

The file `unit_name.php` must return an object. The constructor can set the unit name and, where needed, `$slug`. Defer database queries, loading handlers, changing data and producing output until the CMS calls the relevant method.

To find a handler for a public page, the CMS goes through the unit files. If an object implements `UserArea` and its `$slug` matches the first path segment after any language prefix, the CMS calls `UserArea()`. Otherwise, the search continues.

For example, on a request for `/account/sign-in`, `account.php` returns an object with `$slug` set to `account`. Only when the CMS calls `UserArea()` does the unit load `account/user-area.php` and pass the remaining path, `sign-in`, to the handler.

> Test a new unit on a page handled by another unit. If the CMS opened its file on the way to the home page, how many database queries did it run?

## Entry points

| Interface | Purpose |
|---|---|
| `CMS\Interfaces\UserArea` | Public site |
| `CMS\Interfaces\AdminPanel` | Admin panel |
| `CMS\Interfaces\Cron` | Background tasks |
| `CMS\Interfaces\CLI` | Command line |

A unit object can implement several interfaces. You can also define your own interfaces and entry points for a project.

## Which account is submitting the form?

Users can work under different accounts in separate tabs. If it matters which account performs an action, record the current user ID when the form opens and submit it with the form. This applies even if the user signed in to a second account later.

Before saving, compare that ID with `CMS::$A->current`. If the ID is missing or the values differ, stop the action, preserve the form contents and ask the user to select an account again. Use the current user identified by the CMS to check permissions and determine authorship.

> If someone signs out in another tab, does that change who wrote the comment?

## Directory layout

Start with one file. As the unit grows, you can move handlers, settings or templates into a subdirectory with the same name. A blog unit might look like this.

```text
blog.php
blog/
    admin-panel.php
    user-area.php
```

On first access to `$CMS->blog`, the CMS loads `blog.php` and stores the returned object in the `blog` property. Subsequent reads during the same request return that same object.

Prepare response data in the unit handler. We recommend keeping templates in separate directories according to where they appear.

| Purpose | Directory |
|---|---|
| [Public templates](../user-area/README.md) | `cms/user-area/unit_name/` |
| [Admin panel templates](../admin-panel/README.md) | `cms/admin-panel/unit_name/` |

Place the unit’s static files in `static/unit_name/`.
