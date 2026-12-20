# Newbie gem gift

`newbiegemgift.php` · **Category:** Rewards · **Version:** 2.0.1 · **Author:** Qwyxzl

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives each new player a one-time gift of gems after a set number of new days. Each new day counts up until `target`
is reached; on the next new day the player gets `numgems` gems and the `message` is shown in a starred box. It happens
once per account, and by default only for players with no dragon kills.

## Installing on Resurrection
1. Unzip `newbiegemgift.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `newbiegemgift.php` in `modules/` and this README in `docs/newbiegemgift/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `newbiegemgift` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'newbiegemgift'` to `resurrection_bundled_modules()` and
   `'newbiegemgift' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| givetoold | Give to the players already on the server? (bool) | 1 |
| givetodked | Give the gift to players who have killed the dragon? (bool) | 0 |
| message | Message shown when giving out the gems (text) | thank-you text mentioning "two gems" |
| target | Number of days to wait before giving out the gems (int) | 5 |
| numgems | Number of gems to give (int) | 2 |

Player preferences:

| Preference | Description | Default |
|---|---|---|
| isold | Was the player already created when this was installed (bool) | 0 |
| gotgems | Has the player received their gems yet? (bool) | 0 |
| numdays | Number of days that have passed (int) | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newbiegemgift/newbiegemgift.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- The install sets the installing account's `isold` pref only when an account is signed in, and names the module
  explicitly. Resurrection's upgrade command runs `_install()` again with no player, where the original's
  `set_module_pref()` would read a missing `$session['user']['acctid']` and stop the upgrade.
- Cast the day count and the settings to integers (a blank value would be a TypeError in PHP 8).
- The new gem total is kept at 0 or more, because `gems` is unsigned on strict MariaDB (only a negative `numgems`
  could reach that).

## Limits on Resurrection
- As in 1.1.2, the install marks only the account that installs the module as "old", not every existing player, so
  `givetoold` off does not actually exclude existing players. An administrator can set `isold` per player in Accounts.
- The default message says "two gems" whatever `numgems` is set to (as in 1.1.2).

## Original
The unconverted module and its documentation: [`classic-lotgd/newbiegemgift.php`](../../classic-lotgd/newbiegemgift.php),
[`docs/modules/newbiegemgift.md`](../../docs/modules/newbiegemgift.md).
