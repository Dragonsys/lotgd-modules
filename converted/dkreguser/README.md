# DragonKills & Reg Users

`dkreguser.php` · **Category:** General · **Version:** 2.0 · **Author:** Dragon89

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Prints up to two lines on the login (home) page: "There are a total of N Dragonkills to date." (or "There are no
Dragonkills in this realm.") and "There are a total of N registered players in the realm." Each line can be switched
off in the settings.

## Installing on Resurrection
1. Copy `dkreguser.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'dkreguser'` to `resurrection_bundled_modules()` and
   `'dkreguser' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| showdks | Show the dragon-kill total on the login page | 1 |
| showreg | Show the number of registered players on the login page | 1 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.
- **Bug fix (listed in the original's notes):** the table name `accounts` was written without the table prefix; both
  queries now use `db_prefix("accounts")`.
- The two totals are cast to whole numbers (an empty accounts table gave `NULL` to `number_format()`, a PHP 8.1
  deprecation).

## Limits on Resurrection
- **Overlap with `dksum`.** Both modules print the server-wide dragon-kill total on the login page. They do not
  interfere, but with both active the total appears twice (`dksum` in the admin's own wording and colour,
  `dkreguser` as a fixed sentence). `dkreguser` adds the count of registered players, which `dksum` does not; use
  `dkreguser` with "Show dragonkills" off to get the player count beside `dksum`'s line.
- The player count includes every account (staff, unvalidated accounts and so on).

## Original
The unconverted module and its documentation: [`modules/dkreguser.php`](../../modules/dkreguser.php),
[`docs/modules/dkreguser.md`](../../docs/modules/dkreguser.md).
