# PK Tracking

`pktrack.php` · **Category:** Stat Display · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Counts each player's PvP kills. The count shows in the stat bar (under a heading you choose) and on the player's bio,
and the Hall of Fame gets a "Player Kills" page that ranks players by kills and says whether each one is in your PvP
range. It can also count a defender's win when an attacker loses.

Other modules read the count: **Bloodlust** (`rbufftroll`) turns it into an attack bonus.

## Installing on Resurrection
1. Copy `pktrack.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pktrack` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pktrack'` to `resurrection_bundled_modules()` and
   `'pktrack' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| wo | Stat bar heading the count goes under (Vital Info, Personal Info, Extra Info) | Vital Info |
| losses | Also count a kill for the defender when the attacker loses | No |
| pp | Players per Hall of Fame page | 50 |
| shz | List players with zero kills | Yes |
| dispad | Show staff accounts on the Hall of Fame page | No |

Players can turn the stat bar line off in their preferences.

## Changes from the original
- Version raised from 1.51 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pktrack/pktrack.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- The Hall of Fame queries pass their values as bound parameters instead of building them into the SQL text.
- The Hall of Fame page links now count every ranked player (leaving out hidden staff accounts, as the list does), so
  every page can be reached and none is empty; the original only counted the rows on the current page. Ranks carry on
  across pages instead of starting at 1 on each page.
- Removed the leftover `debug($args)` calls in the PvP hooks.
- The defender's count is only raised for a real account, and missing hook values no longer raise warnings.
- Table headings are escaped, and the table's hard-coded grey background is left to the game's skin.
- An unknown `op` shows an empty Hall of Fame page with its links instead of a page with no header.
