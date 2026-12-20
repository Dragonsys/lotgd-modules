# Morgue

`morgue.php` · **Category:** PQcomp · **Version:** 2.0.1 · **Author:** Lonny Luberts, translated and enriched by LandFloh

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a **Morgue** to the market street of the village named in the settings. The page lists up to 50 players who are dead right now, newest first, and how each one died:
killed by a creature (and where), killed by another player in PvP, or "origin ..., cause of death unknown" when nothing was recorded. When more than 50 bodies are waiting, the
oldest ones are buried: their record is cleared and the news gets a line from the undertaker with one of nine remarks. A player's record is cleared on their next new day.
The module was translated from German.

## Installing on Resurrection
1. Unzip `morgue.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `morgue.php` in
   `modules/`, its banner and `LICENSE` in `assets/morgue/` and this README in `docs/morgue/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `morgue` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'morgue'` to `resurrection_bundled_modules()` and
   `'morgue' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| mourgeloc | The village where the morgue stands (text, up to 25 characters; it follows a rename of the village) | the game's village name |

| Player preference | Description | Default |
|---|---|---|
| died | How the player died (the line shown in the list) | empty |
| killdate | When the player died (a sortable date; empty for the living) | empty |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/morgue/morgue.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`; removed the install and uninstall messages and the empty `morgue__runevent()` (the double underscore meant it was never called).
- **Translated from German into English:** the page, the link, the heading, the "cause of death" and "killed by" lines, the "origin ... unknown" line, the note that the morgue is full,
  the undertaker's news line and its nine remarks, and the setting and preference labels. The file is saved as UTF-8 (the original was Latin-1). The module keeps its name, "Morgue".
- The village setting `mourgeloc` was a `location` setting, a type Resurrection cannot save; it is now a 25-character text setting. A new `changesetting` hook makes it follow a rename of the village
  (the original stopped showing the morgue after a rename).
- `battle-defeat` and `battle-victory` read the enemy from the hook's arguments (the game passes the enemy and the fight type there) instead of the global `$badguy`.
  A lost lesson with the master and a lost fight among the dead (the graveyard) are no longer recorded as a death (the original wrote a cause of death for them, and rewrote the real one after a death).
- Dates are saved as `Y-m-d H:i:s`. The original used `date("Y-m-d h:m:s")`: the 12-hour clock and the month where the minutes belong, so bodies of the same day sorted wrongly.
- The list is one query with bound values (it was a query and a preference lookup for each row, and `value > 0` on text). It shows only the name and the cause of death: no account numbers, logins,
  addresses or other private data.
- **Burying the overflow no longer happens when someone looks at the page** (a GET must not change the game). It happens when a new body arrives in the Land of the Shades. The original's second query
  started at row 52 (`LIMIT 51,...`), so the 51st body was never buried; it now keeps exactly 50. Each body gets its news line once, and only when its record was really still there.
- `shades` and `news-intercept` date only a player who is dead (the original also dated the living, who then carried a stale date into their next death).
- The `village` hook does not fail when the game gives no market street heading or schema.
- The morgue page shows its own banner picture (`assets/morgue/scene.webp`) through the game's `scene` hook (Resurrection Enhanced 1.8.0 or later).

## Limits on Resurrection
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).
- A player who died before the module was installed is listed after they next reach the Land of the Shades (or read the news as a dead player); until then they have no date.
- A death that is not a lost fight (an event or another module that kills the player) shows as "origin ..., cause of death unknown".
- After a forest defeat the cause is the last creature that fought the player; the town named is where the player was.
- Burying clears the morgue's record and writes the news line; it does not touch the player, who stays dead.

## Original
The unconverted module and its documentation: [`classic-lotgd/morgue.php`](../../classic-lotgd/morgue.php),
[`docs/modules/morgue.md`](../../docs/modules/morgue.md).
