# Grotto Logout

`grotto_logout.php` · **Category:** Administrative · **Version:** 1.0.1 · **Author:** MarcTheSlayer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Log Out" link for staff in the Grotto (on Resurrection, the staff pages' navigation), so they can log out
from there and come back to it at their next login. While logged out this way their location shows as `logoutloc`
("The Grotto" by default) in the online list, and their saved location is put back at the next login. Megausers always
get the link; other accounts need the `allow` preference. If an account loses access while its return page is
`superuser.php`, the return page is set back to `village.php`.

## Installing on Resurrection
1. Copy `grotto_logout.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `grotto_logout` 1.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'grotto_logout'` to
   `resurrection_bundled_modules()` and `'grotto_logout' => '1.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| logoutloc | Location shown for players who logged out from the Grotto (string, up to 25 characters) | The Grotto |

| Preference | Description | Default |
|---|---|---|
| allow | Allowed to log out from the Grotto (bool) | 0 |
| lastloc | Location before logging out (text) | (empty) |

## Changes from the original
- Version raised from 0.0.5 to 1.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/grotto_logout/grotto_logout.zip>). Nothing else changed from the tested 1.0.0.
- Added the entry guard and removed the closing `?>`.
- **Behaviour change (how the logout happens):** Resurrection logs out only by a POST from its own logout form; a GET of
  `login.php?op=logout&grotto=1` shows that form, whose address drops `grotto=1`, so the original link never reached
  the module's logout code. "Log Out" now opens the module's page (`runmodule.php?module=grotto_logout&op=logout`),
  which shows the game's logout button posting to `login.php?op=logout&grotto=1` with the game's own sign-out token.
  It is one more click than before. The page is refused (with a way back) for accounts not allowed to use it, and is not
  kept as the player's last page, so after the next login the player sees the staff page they left.
- Resurrection's logout does not save the character, so the logout hook now writes the location and the return page
  to the account with a bound `UPDATE` (otherwise neither change was stored).
- `logoutloc` is now `string,25` (it was an untyped setting) and is cut to 25 characters before it is written: the
  `location` column holds 25, and strict MariaDB refuses a longer value.
- The `allow` preference default was empty; it is now `0`, which fits the `bool` type (same meaning: not allowed).
- Read the superuser flags and the return page with defaults (undefined keys are fatal here).

## Limits on Resurrection
- Resurrection signs a player back in through `badnav.php`, which shows the last page kept for them; the return page
  (`superuser.php`) is now used only by the new day's Continue link. Coming back to the staff pages works because the
  module's logout page is not kept, so the kept page is the staff page the player came from.
- The "Log Out" link shows in the staff navigation under "Module editors" (where every `superuser` hook link goes on
  Resurrection), not under a "Navigation" heading.

## Original
The unconverted module and its documentation: [`classic-lotgd/grotto_logout.php`](../../classic-lotgd/grotto_logout.php),
[`docs/modules/grotto_logout.md`](../../docs/modules/grotto_logout.md).
