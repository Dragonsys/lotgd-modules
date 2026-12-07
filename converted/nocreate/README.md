# No New Account Creation

`nocreate.php` · **Category:** Administrative · **Version:** 2.0 · **Author:** Catscradler

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Closes new account registration while it is active: it hides the "Create a character" link on the home page and,
on `create.php` with no `op` or `op=create`, sends anyone who is not signed in back to the sign-in page, so the
sign-up form can be neither shown nor sent. Activate or deactivate the module to close or open registration.

## Installing on Resurrection
1. Copy `nocreate.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'nocreate'` to `resurrection_bundled_modules()` and
   `'nocreate' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing `?>`. No other change was needed.

## Limits on Resurrection
- The "You are not logged in" message `do_forced_nav()` sets is usually lost for a visitor without a session cookie
  (Resurrection keeps no session for such a visitor); they simply land on the sign-in page.
- Resurrection's `create.php` answers only `op` values `''`, `create` and `val`; `val` (the old validation link) still
  passes through, as before.

## Original
The unconverted module and its documentation: [`modules/nocreate.php`](../../modules/nocreate.php),
[`docs/modules/nocreate.md`](../../docs/modules/nocreate.md).
