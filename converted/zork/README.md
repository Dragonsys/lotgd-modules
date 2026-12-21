# Zork

`zork.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** Deadmouse with help from DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A once-per-day forest event parodying the Zork text adventure. In the growing dark the player must make three right
choices (search the trees, smash the jewel-encrusted egg, search the leaves) before a Grue finds them; three wrong
choices in one stage, or refusing to go down the hatch at the end, start a fight to the death with the Grue. Going
down the hatch frees Deadmouse, who gives one of four rewards: gold, experience, forest fights or favour with the
death overlord. The text blames a random other player for locking him in.

## Installing on Resurrection
1. Unzip `zork.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `zork.php` in
   `modules/` and this README in `docs/zork/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `zork` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'zork'` to `resurrection_bundled_modules()` and
   `'zork' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| mingold / maxgold | Gold reward range | int | 25 / 1000 |
| ffgain | Forest fights reward | int | 4 |
| dmexp | Experience per level reward | int | 50 |
| dmdkbonus | Experience per dragon kill reward | int | 4 |
| dmdeath | Favour reward | int | 100 |
| creaturelevel | Grue level = player level + this | int | 1 |
| creatureattack | Grue attack = player attack × this | floatrange 0-10 | 1.4 |
| creaturedefense | Grue defense = player defense × this | floatrange 0-10 | 0.9 |
| creaturehealth | Grue hitpoints = player max hitpoints × this | floatrange 0-10 | 1 |
| exploss | Experience lost per level on defeat (unused, see below) | int | 100 |
| expgain | Experience per level for killing the Grue | int | 50 |
| expbonus | Experience per dragon kill for killing the Grue | int | 4 |

| Preference | Description | Type | Default |
|---|---|---|---|
| zorkperf | Did the event today | bool | 0 |
| searchtimes | Wrong choices in the current stage | int | 0 |
| wrong1 / wrong2 / wrong3 | Which wrong choices were tried | bool | 0 |
| encounter | Grue fight in progress (forest encounter id), view only | viewonly | (empty) |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/zork/zork.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- Removed the colour codes from the author (it is shown escaped).
- The file was saved in Windows-1252; it is now UTF-8 (the "Red Bull™" sign was a single 1252 byte, which would have
  printed as a broken character).
- **The multiplier settings** `creatureattack`, `creaturedefense` and `creaturehealth` were declared `int` with the
  defaults 1.4, 0.9 and 1, so the settings page could not keep 1.4 or 0.9. They are now `floatrange,0,10,0.1`.
- The forest event chance was computed (`require_once(...); return zork_chance();`), which Resurrection refuses at
  runtime. The event is now registered with the plain chance `"return 100;"`, and a new `collect-events` hook gives
  it, on every draw, the chance `zork_chance()` gives (0 once the player has had the event today, else 100). It then
  shares the draw out among the events again exactly as the game's `module_collect_events()` does. An event the game
  has blocked stays at 0.
- **The random other player** (who "locked Deadmouse in"): the query used an undefined `$id` (a PHP 8 warning, fatal
  here) and could pick the player themselves. It now excludes the player by account id as a bound parameter
  (`acctid<>?`) and picks a random living account; with no other living player it uses the original's stand-in name,
  "Phair".
- **The fight is handed to the forest.** In 1.1.2 the Grue fight ran inside the event (`battle.php` and `fightnav()`
  while `specialinc` was set, with its own creature type `grue`). Resurrection refuses that. Now:
  1. "Grue Attack" opens a page that ends the event and stores the Grue as an ordinary forest fight (type `forest`, a
     fresh encounter id; the original's name, weapon and stats from the settings), after the forest's own check that
     the player may start a fight. The stored fight is checked again with the forest's reader; if either check fails,
     nothing is stored and the Grue slinks off (the event ends).
  2. That page has one link, **Fight the Grue**, to the forest's fight page (`forest.php?op=fight`). From there it is
     a normal forest fight: Fight and Run buttons, specialty skills, each round a POST on the forest's route. This is
     one more click than the original.
  3. Starting the fight costs no forest turn, as in the original.
  4. The Grue carries 0 gold and 0 experience; the win is settled by the forest (`forestvictory()`), so the page adds
     "You have slain The Grue!" and "You receive 0 total experience!". The module's own win runs from the
     `battle-victory` hook, only for this fight (the `encounter` preference must equal the fight's id): the original's
     text, 1 gold, level × `expgain` + dragon kills × `expbonus` experience and the news line.
  5. A flawless win gives no extra turn (the fight carries the forest's `denyflawless` text). The forest's random gem
     on a win is suppressed through `alter-gemchance` (1 in 2147483647, the nearest the forest's roll allows to
     "never").
  6. **The death and its experience loss.** The original printed "You lose (level × `exploss`) experience" but never
     subtracted it. A loss is now the forest's defeat, which does what its text says: all gold on hand and the
     `forestexploss` setting's percent of experience (10% by default) are lost, and the page says so ("All gold on
     hand has been lost! 10 % of experience has been lost!"). The Grue's death line ("took advantage of the darkness
     and bit your face off!") is shown first. The original's own experience line is gone so the player is not told of
     a loss twice, and nothing is taken on top of the forest's loss; the `exploss` setting is kept (labelled unused)
     so a saved value is not refused.
- The original's in-event `op=fight` case and its `if ($battle)` block are gone (the forest runs the fight).
- New hooks: `collect-events` (above), `battle-victory`, `battle-defeat` (clears the preference), `alter-gemchance`
  (above) and `creatureportrait` (the card shows the monster portrait). The `newday` hook also clears a preference
  left by a fight that ended another way (e.g. a successful Run), unless that fight is still stored. New view-only
  preference `encounter`.
- The Grue's `creatureid` is 2147483647, the highest the forest accepts; no real creature has it. Its stats are whole
  numbers, its level at least 1 and its hitpoints at least 1.
- The news lines put the player's name in as an argument (`%s`) instead of joining it into the format text, where a
  `%` in a name would break it.
- Settings and prefs are cast to integers (or floats for the multipliers); rewards, favour and forest fights are kept
  at 0 or more (unsigned columns). The module is named in every `get_module_setting()`/`get_module_pref()`/
  `set_module_pref()`/`increment_module_pref()`. `op` is read as text.

## Limits on Resurrection
- **The player can now flee the Grue.** The forest's fight always offers Run (1 in 3 succeeds, no reward and no
  penalty); the original had no Run link.
- **Death uses the forest's rules and news** (above). The news line is the forest's ("has been slain in the forest by
  The Grue" with a taunt), not "had their face bitten off by A Grue".
- **The win page reads as a forest win** (above), and the forest raises the player to at least 1 hitpoint.
- The event chance shown in the module's event list is the registered 100; the chance used is set by the
  `collect-events` hook.
- The "Red Bull™" reward text is kept as in the original.
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/zork.php`](../../classic-lotgd/zork.php),
[`docs/modules/zork.md`](../../docs/modules/zork.md).
