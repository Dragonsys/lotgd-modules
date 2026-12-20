# Bio Viewing

`bioviewing.php` · **Category:** Administrative · **Version:** 4.0.1 · **Author:** DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds extra character details to every player's bio page: gold, gold in bank, gems, experience, charm, weapon, armour,
attack, defence, hitpoints, maximum hitpoints, turns, player fights, favor and the time the player was last on. The admin
chooses which of them everyone sees (shown in yellow), or turns on all of them at once. Each account also has a
preference for each detail (set in the account editor, see below) that shows it in other players' bios for that
account's owner when viewing (shown in red, so it is clear it is not a game setting). By default only "Last On" is shown. When Bio: Show Weapon/Armor (`bioequip`) is active it shows the
weapon and armour instead, so the two never print the same row twice.

## Installing on Resurrection
1. Unzip `bioviewing.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `bioviewing.php` in `modules/` and this README in `docs/bioviewing/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `bioviewing` 4.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'bioviewing'` to `resurrection_bundled_modules()` and
   `'bioviewing' => '4.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Meaning | Default |
|---|---|---|
| `masterssee` | Everyone sees all details | No |
| `sseegold`, `sseegoldbank`, `sseegems`, `sseeexp`, `sseecharm`, `sseeweapon`, `sseearmor`, `sseeattack`, `sseedefense`, `sseehitpoints`, `sseemaxhitpoints`, `sseeturns`, `sseepvps`, `sseefavor` | Everyone sees this detail | No |
| `sseelaston` | Everyone sees the last time on | Yes |

Preferences of the player (they appear on the Accounts editor's module page, not on the player's Preferences page,
because their names do not start with `user_`): `mastersee` (see all details) and `seegold`, `seegoldbank`, `seegems`,
`seeexp`, `seecharm`, `seeweapon`, `seearmor`, `seeattack`, `seedefense`, `seehitpoints`, `seemaxhitpoints`, `seeturns`,
`seepvps`, `seefavor`, `seelaston`, all No by default.

## Changes from the original
- Version raised from 3.01 to 4.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 4.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bioviewing/bioviewing.zip>). Nothing else changed from the tested 4.0.
- Added the entry guard and removed the closing `?>`.
- **Which player's details are shown.** The original read the account from `httpget('char')` and looked for it as an
  `acctid`, but the bio page is normally opened with the player's login in `char`, which matched nobody. The module now
  takes the account id from the `biostat` hook's own arguments, so it shows the right player whichever form `char` has.
- The query uses a bound parameter (`acctid=?`) instead of the id written into the SQL text. The line
  `$row2[login] = rawurlencode($row2[login]);` (a bare constant, fatal on PHP 8, and `login` was not selected) is gone.
- A player that no longer exists, or a hook with no account id, prints nothing instead of reading from `false`.
- The 15 near-identical print lines are one loop over a list (same labels, same order, same yellow and red rows, same
  "setting beats preference" rule); every value is printed through `%s`, so a weapon or armour name with HTML shows as
  text, and a lone backtick at the end of a name is dropped (the game's text encoder stops on it).
- The label of the maximum hitpoints row in yellow read "`axhitpoints" (a broken colour code); it now reads
  "Maxhitpoints", as the red row did.
- Settings and preferences are read with the module name given (`get_module_setting(..., "bioviewing")`).

## Limits on Resurrection
- The `bioequip` hook registration is kept as in the original, but no game page fires it, so it does nothing. The module
  still stands aside for Bio: Show Weapon/Armor by checking `is_module_active("bioequip")`, as the original did.
- "Last On" shows the stored date and time as written ("2026-12-01 10:20:30"), as the original did, not the "3 days ago"
  form of the game's own bio line.

## Original
The unconverted module and its documentation: [`classic-lotgd/bioviewing.php`](../../classic-lotgd/bioviewing.php),
[`docs/modules/bioviewing.md`](../../docs/modules/bioviewing.md).
