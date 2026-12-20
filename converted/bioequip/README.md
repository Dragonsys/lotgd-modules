# Bio: Show Weapon/Armor

`bioequip.php` · **Category:** General · **Version:** 1.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows the weapon and armour a player has equipped on that player's bio page. Each player can turn this off with a
preference ("Do you wish for others to be allowed to see what armor/weapon you have equipped from your bio"); the admin
can turn on an override that shows the equipment whatever the player chose. When it is active, Bio Viewing
(`bioviewing`) leaves its own weapon and armour rows out, so the bio shows each of them once.

## Installing on Resurrection
1. Unzip `bioequip.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `bioequip.php` in `modules/` and this README in `docs/bioequip/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `bioequip` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'bioequip'` to `resurrection_bundled_modules()` and
   `'bioequip' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Meaning | Default |
|---|---|---|
| `override` | Does the admin override the user's decision | No |

Player preference: `user_showequip` (let others see my weapon and armour), Yes by default. It is on the player's
Preferences page.

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bioequip/bioequip.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard and removed the closing `?>`.
- The account id comes from the hook's arguments and the weapon/armour query uses a bound parameter (`acctid=?`).
  A player that no longer exists prints nothing.
- Weapon and armour names are printed through `%s` (HTML in a name shows as text), and a lone backtick at the end of a
  name is dropped (the game's text encoder stops on it). Settings are read with the module name given.
- The commented-out `vertxtloc` line (the version-check address, which Resurrection does not use) is kept as a comment.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/bioequip.php`](../../classic-lotgd/bioequip.php),
[`docs/modules/bioequip.md`](../../docs/modules/bioequip.md).
