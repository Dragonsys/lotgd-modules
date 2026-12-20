# The Haunted Museum

`haunted.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** Lurch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
The player falls down a hole into an underground museum (announced in the news) and picks a door. The left door
leads to a mummy fight, gold trinkets (level x 50 gold) or a weapon cleaner that gives the 15-round "Blue-Glow" buff
(enemy defense halved, survives a new day). The right door leads to a gold watch (level x 15 gold), lipstick (+1 charm)
or simply back to the forest. Looking for another way out costs 1 charm and a mocking news line. Beating the Museum
Mummie gives 12% of current experience; losing kills the player and cuts their graveyard fights by a quarter.

## Installing on Resurrection
1. Unzip `haunted.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `haunted.php`
   in `modules/` and this README in `docs/haunted/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `haunted` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'haunted'` to `resurrection_bundled_modules()` and
   `'haunted' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
No settings.

| Preference | Description | Type | Default |
|---|---|---|---|
| encounter | The forest encounter id of the mummy fight the player is in (empty when none); shown only | viewonly | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/haunted/haunted.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- `$session[user][specialinc]` and `$session[user][experience]` used bare keys (undefined constants, a fatal error on
  PHP 8 at the event's first line); they are now quoted.
- Removed the `page_header()` call inside the event (the forest page already has its header).
- The broken Windows-1252 character after "Blue-Glow" (byte 0x99) is now the UTF-8 "™" it stood for.
- The two `debuglog()` calls passed the gold amount as the log's target account; the amount is now part of the message.
- Leaving by the ladder takes the charm point only when the player has one (charm is unsigned on strict MariaDB).
- Gold rewards are cast to integers; `op` is read as text; the first page also answers `op=search`; an unknown step
  ends the event.
- **The mummy's defense.** The original read `$session['user']['defence']` (misspelled, missing: a PHP 8 warning,
  fatal here), so in 1.1.2 the mummy always had 0 defense. It now has the defense of a forest creature of its own
  level (the player's level + 2, at most 18) from the game's creature table, between the creatures a level below
  and a level above it (for example 7 at level 5, 14 at level 10, 24 at level 17). The author's 1.3 x the player's
  defense would have made it far tougher than anything else at its level.
- **The mummy fight is handed to the forest** (Resurrection refuses a fight inside an event):
  1. "Fight" opens a page that ends the event and stores the Museum Mummie as an ordinary forest fight (level + 2,
     1.5 x the player's attack, the creature table's defense for its level, 2.25 x maximum hitpoints, rounded to whole numbers), after the forest's
     own check that the player may start a fight; the stored fight is checked again with the forest's reader. If
     either check fails, nothing is stored and the player slips out by an exit door (the event ends).
  2. That page has one link, **Fight the Museum Mummie**, to the forest's fight page (`forest.php?op=fight`). This
     is one more click than the original.
  3. Starting the fight costs no forest turn, as in the original.
  4. **Win** (`battle-victory` hook, only for this fight: the `encounter` preference must equal the fight's id): the
     original's text and 12% of current experience. The mummy carries 0 gold and 0 experience, so the page also says
     "You have slain Museum Mummie!" and "You receive 0 total experience!".
  5. A flawless win gives no extra turn (`denyflawless`), and the forest's random gem on a win is suppressed through
     `alter-gemchance` (1 in 2147483647).
  6. **Loss** (`battle-defeat` hook): graveyard fights cut to 75% (rounded, at least 0) and the original's debug log
     line. The original's death lines are the mummy's win line, shown by the forest's defeat page.
  7. The original's in-event `op=fight` and `op=run` steps are gone.
- New hooks: `battle-victory`, `battle-defeat`, `alter-gemchance`, `creatureportrait` (undead portrait), `newday`
  (clears an `encounter` left by a fight that ended another way). New view-only preference `encounter`.

## Limits on Resurrection
- **Death uses the forest's rules and news.** All gold on hand is lost (as in the original) and the `forestexploss`
  setting's percent of experience (10% by default, the original's fixed 10%). The news line is the forest's ("has
  been slain in the forest by Museum Mummie" with a taunt), not "was killed by the Museum Mummie".
- **The player can now flee the mummy.** The forest's fight always offers Run (1 in 3 succeeds, no reward and no
  penalty); the original refused every Run.
- **The win page reads as a forest win** (above), and the forest raises the player to at least 1 hitpoint.
- The mummy gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the
  original.
- As in the original, the event has chance 100 and no daily limit, and the "discovered the Haunted Museum" news line
  is posted each time the first page is shown.
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.

## Original
The unconverted module and its documentation: [`classic-lotgd/haunted.php`](../../classic-lotgd/haunted.php),
[`docs/modules/haunted.md`](../../docs/modules/haunted.md).
