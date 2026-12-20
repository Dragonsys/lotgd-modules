# About this Server

`classic-lotgd/aboutThisServer.php` · **Category:** Administrative · **Version:** 1.0.1 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Resurrection compatibility
**Converted as `aboutthisserver`.** The converted copy is [`converted/aboutthisserver`](../../converted/aboutthisserver/): it is renamed to all lower case because Resurrection opens a module's settings page only for a lower-case module name (`resurrection_editor_module()` in `lib/typed_editor.php` accepts `[a-z][a-z0-9_]*`), and this module's settings (the server name, short name and description) could not be saved under its original name. This page keeps documenting the original `modules/aboutThisServer.php`.

## Summary
Replaces the core About page with a module page showing your server name and a free-text description of the server. Written for Legend of the Blue Dragon (LotBD); on stock 1.1.x it mostly works but the nav-rewriting part looks for a LotBD nav section name.

## What it does
- On the login page (`index` hook) and the news page footer it hides the core `about.php` links and adds "About <short name>" pointing to the module page.
- On `about.php` with no `op`, it sends a `Location:` header to the module page, so the module page replaces the core About page. Sub-pages (Game Setup Info, Module Info, License Info) still go to `about.php`.
- The module page shows "About <name>" as a heading and the `message` setting below it, then navs to the three core About sub-pages and either "Login Page" (logged out) or "Return to the news" (logged in).
- On `about.php` it also tries to re-add every nav in the "About LoBD" section with an extra `x=x` parameter (so they are not caught by its own block).

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the server | Legend of the Blue Dragon |
| short_name | Short name of the server | LotBD |
| message | Describe your server (textarea, colour codes allowed) | This is an LotBD server! |

## Player preferences
None.

## Hooks
- `about` (priority 99), `footer-about`: adds the "About <short name>" nav header; on `about.php` re-adds the core About navs and redirects to the module page when no `op` is given.
- `index`: blocks `about.php` links on the login page and adds the module link under "Other Info".
- `footer-news`: same, under "News".

## Database & files
No tables or extra files.

## Notes
- Sets `allowanonymous` and `override_forced_nav`; the run page only reads settings and takes no input, so this is harmless.
- The nav loop reads `$navbysection['About LoBD']`. Stock 1.1.x uses the section "About LoGD", so the index is missing and the `foreach` raises a warning (PHP 8) and does nothing. The redirect still works.
- `header('Location: ...')` is sent without `exit`, so `about.php` keeps rendering its output before the browser follows the redirect.
