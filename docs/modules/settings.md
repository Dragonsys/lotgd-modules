# Settings

`classic-lotgd/settings.php` · **Category:** Miscellaneous · **Version:** 0.0.1 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
A replacement for the core Preferences page from Legend of the Blue Dragon, grouping account, display and game options plus every module's `user_` prefs into categories. It has a serious SQL injection and lets players write any module pref, so it should not be enabled as is.

## Resurrection compatibility
**Not planned for conversion.** The core preferences page already saves module preferences.

## What it does
- **Village and news footer**: adds "*Settings*" (to `runmodule.php?module=settings`) and hides the core `prefs.php` link.
- **Settings page**: category navs (Account, Display, Game Behavior, plus one per module that has `user_` prefs). Each category shows a form:
  - Account: bio, new password / old password, email.
  - Display: skin (stored in a cookie by JavaScript), language, commentary timestamps.
  - Game Behavior: email on mail, system mail emails, profanity in mail, time offset, holiday text, jump-to-commentary.
  - Module categories: each active module's prefs whose names start with `user_`, optionally moved into another category by the `rewrite` setting.
- **Saving**: changed values are written to the player's core prefs or (for keys like `module__user_x`) to module prefs. A correct old password plus a new password changes the password (double-md5) and sends a system mail.
- **Admin side**: on the module manager page the `rewrite` setting is rebuilt automatically from all modules' `user_` prefs (a JSON map of `module__pref` to category name). Admins edit that JSON to move prefs between categories.
- Fires `prefs-change` and `prefs-format` hooks for other modules.

## Settings
| Setting | Description | Default |
|---|---|---|
| rewrite | JSON map of `module__pref` to the category it appears in (generated) | built from the database |

## Player preferences
None.

## Hooks
- `village` – Settings nav under the "other" heading, blocks `prefs.php`.
- `footer-news` – Settings nav on the news page, blocks `prefs.php`.
- `footer-modules` – rebuilds the `rewrite` setting when module settings are viewed or saved.

## Database & files
Reads `modules` and `module_userprefs`; writes `accounts.password` and `accounts.prefs` directly. No tables or bundled files.

## Notes
- Written for Legend of the Blue Dragon: it expects the `prefs-format`/`prefs-change` hooks, a `theme` form field type and `module_status()`/`MODULE_FILE_NOT_PRESENT`, and uses the `?:` and `[]` syntax (PHP 5.4+). Stock 1.1.x core does not call these hooks and may not have the other pieces.
- **Security – SQL injection:** on save, every POSTed field that is not a module key goes into `$session['user']['prefs']`, which is serialized and written with `UPDATE accounts SET prefs = '$prefs'` unescaped. A quote in any field breaks out of the string, so a player can change any column of their own account (e.g. `superuser`).
- **Security – arbitrary module prefs:** any POST key containing `__user` or `__check` is split on `__` and written with `set_module_pref($part1, $val, $part0)`, so a key such as `somemodule__gold__user` sets any pref of any module for the player. Any POST key also becomes a core pref.
- The password change compares `md5(md5(old))`; it does not check password length or confirmation, and the email field is saved as a pref rather than changing the account's email address.
- `getmoduleinfo` runs a database query whenever module info is read, and reads an undefined `$info['settings']['rewrite']`.
- The "hide language when fewer than 3 languages" check unsets `$prefs['Display']['language']` instead of `$prefsFormat`, so it never takes effect.
- The skin JavaScript assumes a `template` field exists and errors on other category pages; the cookie's `expires=86400` is not a valid date. The file's own @todo says template handling is unfinished.
- The `addnav` after `redirect()` is dead code.
