# Staggering Warrior

`staggeringwarrior.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** Eth

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: a struggling figure turns out to be a reanimated skeleton. Drawing closer, it attacks (4 in 10), the
player may fight it or try to escape (1 in 3, costing a forest fight); it collapses (4 in 10), with a 50% chance of
level x 35 gold (and a 1 in 4 chance of a gem as well); or it is a prank (2 in 10) by another, randomly picked
living player, named in a news line. Beating the Undead Warrior pays level x 45 gold, 1-3 gems and level x 23
experience. The event happens once a day or once per dragon kill.

## Installing on Resurrection
1. Unzip `staggeringwarrior.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `staggeringwarrior.php` in `modules/`, the `staggeringwarrior/` folder in `modules/` and this README in
   `docs/staggeringwarrior/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `staggeringwarrior` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'staggeringwarrior'` to `resurrection_bundled_modules()` and
   `'staggeringwarrior' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| spookchance | Chance of encountering the warrior | range 0-100 | 50 |
| spookencounter | Encounter once per day (Newday) or once per dragon kill | enum | Newday (`0`) |

| Preference | Description | Type | Default |
|---|---|---|---|
| seenspook | Encountered the warrior (reset at new day or dragon kill) | bool | 0 |
| encounter | The forest encounter id of the fight the player is in (empty when none); shown only | viewonly | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/staggeringwarrior/staggeringwarrior.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>` at the end of the file. The `staggeringwarrior/` folder holds only
  the original `readme.txt`, copied unchanged.
- `case forest:` used the bare word `forest`, an undefined constant (a fatal error on PHP 8). It is now the string
  `"forest"`. `$from` is always set (`forest.php?`). The first page also answers `op=search`.
- `spookencounter` had no default; it is now `0` (Newday), which is how the original behaved without one
  (Resurrection checks a default against its type).
- **Event chance.** The forest event chance was computed (`require_once(...); return staggeringwarrior_test();`),
  which Resurrection refuses at runtime. The event is now registered with the plain chance `"return 50;"`, and a new
  `collect-events` hook gives it, on every draw, the chance `staggeringwarrior_test()` gave in 1.1.2 (`spookchance`,
  or 0 once seen). It then shares the draw out among the events again exactly as the game's `module_collect_events()`
  does. An event the game has blocked stays at 0.
- **The prank's player query.** It put the account id and an `e_rand()` seed into the SQL text; the id is now a bound
  parameter and the order is `ORDER BY RAND()`. It still picks one living player other than the current one, and
  still names them in the news, as before.
- **No other player.** With no row, the original read `$row['name']` from `false` (a PHP 8 warning, fatal here). Now
  the prankster stays hidden (a giggle from the branches) and no news line is posted.
- The forest fight lost on a successful escape is taken only when the player has one (turns is unsigned).
- **The fight is handed to the forest** (Resurrection refuses a fight inside an event):
  1. "Fight" opens a page that ends the event and stores the Undead Warrior as an ordinary forest fight (the
     original's name, weapon, the player's level, attack, defense and maximum hitpoints), after the forest's own
     check that the player may start a fight; the stored fight is checked again with the forest's reader. If either
     check fails, nothing is stored and the warrior collapses into a heap (the event ends).
  2. That page has one link, **Fight the Undead Warrior**, to the forest's fight page (`forest.php?op=fight`), where
     each round is a POST on the forest's route. This is one more click than the original.
  3. Starting the fight costs no forest turn, as in the original.
  4. **Win** (`battle-victory` hook, only for this fight: the `encounter` preference must equal the fight's id): the
     original's text, level x 45 gold, 1-3 gems, the news line and `seenspook`. The level x 23 experience is the
     warrior's `creatureexp`, paid exactly by the forest (same level), so the page says "You have slain Undead
     Warrior!" and "You receive N total experience!" instead of the original's experience line.
  5. A flawless win gives no extra turn (the fight carries the forest's `denyflawless` text). The forest's random gem
     on a win is suppressed through `alter-gemchance` (1 in 2147483647, the nearest the forest's roll allows to
     "never").
  6. **Loss** (`battle-defeat` hook): sets `seenspook`. The death line ("You let loose a pained cry...") is the
     warrior's win line, shown by the forest's defeat page.
  7. The original's in-event `op=fight` and `op=run` steps and the enemy's `"type"=>"forest"` key are gone.
- New hooks: `collect-events`, `battle-victory`, `battle-defeat`, `alter-gemchance`, `creatureportrait` (the
  warrior's card shows the undead portrait). `newday` also clears an `encounter` left by a fight that ended another
  way (a successful Run), unless that fight is still stored. New view-only preference `encounter`.
- Rewards are whole numbers; settings and prefs are cast to integers and name the module; `op` is read as text. An
  event page with an unknown step ends the event.

## Limits on Resurrection
- **Death uses the forest's rules and news.** The original let the player keep half their gold on a loss and took no
  experience; the forest's defeat takes all gold on hand and the `forestexploss` setting's percent of experience (10%
  by default). The news line is the forest's ("has been slain in the forest by Undead Warrior" with a taunt), not
  "was slain by an undead warrior in the forest today!".
- **The player can now flee the fight.** The forest's fight always offers Run (1 in 3 succeeds, no reward and no
  penalty); the original refused every Run ("the undead warrior blocks your path!"). A player who flees has not been
  marked as having seen the warrior, so it can come back.
- **The win page reads as a forest win** (above), and the forest raises the player to at least 1 hitpoint.
- The warrior gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the
  original, which built it directly.
- As in the original, the prank news line names an uninvolved, randomly picked player without their knowledge.
- The event chance shown in the module's event list is the registered 50; the chance actually used is set by the
  `collect-events` hook.
- Another module's `alter-gemchance` or `collect-events` hook that runs after this one could change the gem chance or
  the event chances back.

## Original
The unconverted module and its documentation: [`classic-lotgd/staggeringwarrior.php`](../../classic-lotgd/staggeringwarrior.php),
[`classic-lotgd/staggeringwarrior/`](../../classic-lotgd/staggeringwarrior/),
[`docs/modules/staggeringwarrior.md`](../../docs/modules/staggeringwarrior.md).
