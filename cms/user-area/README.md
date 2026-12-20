# Public templates

[Русская версия](README.ru.md) · [Units](../units/README.md)

To move a static page heading below the cover image, open `StaticPage.php`. If that requires a change to SQL, check where the unit started making layout decisions.

## Where to make changes

| What you want to change | File or directory |
|---|---|
| Site layout, `<head>` and sidebar | `index.php` |
| Home page | `main.php` |
| Static page | `StaticPage.php` |
| Account pages | `unit-account/object.php` |
| Error pages | `error.php` |
| Maintenance page | `maintenance.php` |
| Shared template fragments | `includes/` |
| Translations | `l10n/` |

Give a new unit its own template directory.

## Where the browser tab title comes from

The unit passes the title, description and page content to `StaticPage.php`. The template displays the heading above the text and passes the title and description to `index()`. The layout uses those values in `<head>`.

## Account block

The account block is part of the site layout, just like the menu and footer. Guests see a sign-in form. Signed-in users see their account details and, when other accounts are available, an account switcher.

The block lives in a separate file in `includes/` to keep the layout easy to read. If you move the form, check that the instructions on the sign-in page still point to the right place.
