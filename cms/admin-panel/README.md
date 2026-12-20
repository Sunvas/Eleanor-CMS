# Admin panel templates

[Русская версия](README.ru.md) · [Units](../units/README.md) · [Public templates](../user-area/README.md)

Where does the Delete button go? The template decides. May this user delete the page? The unit decides.

## Where to make changes

| What you want to change | File or directory |
|---|---|
| Panel layout | `index.php` |
| Sidebar menu | `sidebar/` |
| Sign-in form | `SignIn.php` |
| Error page | `error.php` |
| List of static pages | `static/items.php` |
| Form for creating and editing a page | `static/item.php` |
| Vue application setup | `app.php` |
| Shared template fragments | `includes/` |
| Translations | `l10n/` |

Group each unit’s templates in a separate directory. For example, `static/` keeps the page list and edit form together.

## Who checks permission to delete a page?

The page list template in `static/items.php` passes `$items` and `$can_delete` to Vue. The latter determines whether the user sees a Delete button next to each page.

When the delete request arrives, the unit checks the user’s permissions again. Hiding a button cannot prevent deletion on its own.

To change the button’s tooltip, edit the translation. The rule for deleting a page stays the same.
