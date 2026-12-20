# Eleanor CMS

[Русская версия](README.ru.md) · [Installation](install/README.md) · [Development principles](#development-principles) · [MIT license](LICENSE)

Eleanor CMS is a content management system built with PHP and MySQL. One PHP file is enough to add a section to your site. Two tabs in the same browser are enough to work with two accounts.

## What Eleanor CMS offers

- **MIT license.** You can use and modify the CMS without displaying a logo, copyright notice or link to Eleanor CMS on your site. Keep the copyright notice and license text when distributing the software.
- **No third-party PHP dependencies.** The CMS runs on our own [Eleanor PHP Library](https://github.com/Sunvas/eleanor-php-library). There are no additional PHP libraries or frameworks to install.
- **No frontend build step.** Edit the bundled JavaScript and CSS files in any text editor. Changes require neither `npm` nor compilation.
- **Documentation alongside the code.** Project directories include READMEs in English and Russian. Comments in the source explain what classes and methods do.

## Users and security

- **Multiple accounts at once.** Edit the site in one tab and see it as a regular user in another. You can also stay signed in to the same account on several devices.
- **Two-factor authentication and account recovery.** With two-factor authentication enabled, you can sign in with any two of three credentials — your password, a code from an authenticator app (TOTP) and a single-use recovery code. Forgot your password? Use TOTP and a recovery code. Lost your phone? Use your password and a recovery code.
- **Groups and permissions.** Users can belong to several groups. To change permissions for the entire editorial team, update the roles assigned to its group.
- **Minimal cookie use.** A sign-in with “Remember me” uses one shared authentication cookie. For temporary sign-ins, the CMS adds a session cookie for each account. Under [EU guidance on cookies](https://europa.eu/youreurope/business/growing/digitalising/online-privacy/index_en.htm#main-article), cookies strictly necessary for a sign-in requested by the user do not require separate consent.
- **XSS protection.** The CMS marks approved scripts with a `nonce` attribute. The site’s [Content Security Policy](https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/CSP) tells browsers to block inline scripts without a matching `nonce`.

## Architecture and tools

- **Single-file extensions.** Eleanor CMS groups site features into units. A simple unit needs just one PHP file in `cms/units/` and no configuration entry. Classes, interfaces, traits and enums load automatically from their respective directories.
- **Clean URLs without a central route table.** In `/account/sign-in`, the first segment selects the `account` unit. The unit decides how to handle the rest of the path, `sign-in`.
- **One directory for static files.** [`static/`](static/README.md) holds stylesheets, scripts and images for the site, the admin panel and all units, along with uploaded files. Configure the web server to block direct access to `cms/` and disable PHP execution in `static/`. These rules stay the same as you add units.
- **Asynchronous events.** When a user registers, the CMS records a `UserCreated` event and schedules the associated tasks. A background task can send a notification without making the visitor wait for delivery.
- **Command-line installation and administration.** The installer runs in a browser or a terminal. Run `php cli.php dry-run` from `install/` to check the configuration and system requirements without making changes. Units can add their own commands. For example, run `php cli.php users help` from the root of an installed site to list the user management commands.

## How a page comes together

> If you found out the article title too late, perhaps you started rendering the page header too early.

Suppose an article is published as a static page. The `static` unit fetches the text and title in a single database query. The page template places the heading above the text and passes the title to the layout. The layout appends the site name and renders `<title>`.

In HTML, the browser tab title comes before the article heading. In PHP, we prepared them in the opposite order.

[Units](cms/units/README.md) · [Public templates](cms/user-area/README.md) · [Admin panel templates](cms/admin-panel/README.md)

## Development principles

1. **Return an object when a unit loads.** The CMS may open several files to find a handler. Database queries can wait until it calls a method on the selected unit.
2. **Start in the unit.** If only the blog needs a feature, put it in the blog directory. A second use case will tell you more about what belongs in the core.
3. **Keep markup in templates.** A unit selects the article. The template decides where the heading goes and which tag to use.
4. **Let the unit define the main content.** Remove the exchange rates from a news article. The article is still there. Now remove them from the exchange rates page. What’s left?
5. **Cache expensive work where it happens.** The code that fetches exchange rates knows when to refresh them. Why fetch the rates again when the theme changes?
6. **Run site maintenance in the background.** Schedule a task to remove old sessions. Why make the first visitor of the week wait for cleanup?
7. **Write templates in PHP.** The usual functions, conditions and loops are available. The same `php -l` command checks the syntax of both templates and units.
8. **Explain the decision.** A comment on retention should answer “Why a year?” The reader can already see `INTERVAL 1 YEAR`.

---

Inspired by [The Best Motherfucking Website](https://thebestmotherfucking.website/).
