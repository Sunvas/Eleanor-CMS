[Русский язык](README.ru.md)

This directory contains CMS units — components that implement website functionality.

Each unit is represented by a PHP file named `unit_name.php`. This file must return an object. The standard CMS entry points are defined by interfaces.

- `CMS\Interfaces\UserArea` — the unit is available from the public user area.
- `CMS\Interfaces\AdminPanel` — the unit is available from the admin panel.
- `CMS\Interfaces\Cron` — the unit can be executed as a background task.
- `CMS\Interfaces\CLI` — the unit can be executed from the command line.

A unit object may implement several standard interfaces at the same time. Projects may also define additional interfaces and entry points when custom execution contexts are needed.

## Loading a unit

To find a request handler, the CMS loads `unit_name.php` and checks whether the object implements `UserArea`. If it does not, or if `$slug` does not match the first path segment after any language prefix, the CMS moves on to the next unit.

Keep the file small. Loading it should only create and return the unit object. The constructor may set the unit name and `$slug`. Defer database queries, loading handlers, changing data and producing output until the CMS calls the relevant method.

For example, [account.php](account.php) sets the unit name and `$slug` in its constructor. It loads [user-area.php](account/user-area.php) only when the CMS calls `UserArea()`.

## Directory layout

The optional `unit_name/` directory can hold handlers, configuration, templates and other files used by the unit.

A `blog` unit might use the following layout.

```text
blog.php
blog/
	admin-panel.php
	user-area.php
```

On first access to `$CMS->blog`, the CMS loads `blog.php` and stores the returned object in the property. Subsequent reads of the property return the same object.

The recommended template directory depends on where the unit is used.

- `cms/admin-panel/unit_name/` — templates for the admin panel.
- `cms/user-area/unit_name/` — templates for the public user area.

Static files used by a unit must be placed in the `static/unit_name/` directory.
