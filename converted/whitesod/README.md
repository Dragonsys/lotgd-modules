# White Screen of Death

`whitesod.php` · **Category:** Forest Specials · **Version:** 4.0.2 · **Author:** DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A joke forest encounter: the "White Screen of Death" (a nod to blank-page server errors) attacks as a monster built
from the player's own stats (their attack, 90% of their defense, 95-104% of their maximum hitpoints, one level
lower). While the fight goes on it may steal forest fights. Winning pays experience (level × 44 + 4 per dragon kill),
250 gold and a forest fight; losing is a death in the forest. Players meet it once per day, from the level set in
`levellimit`.

## Installing on Resurrection
1. Unzip `whitesod.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `whitesod.php` in `modules/` and this README in `docs/whitesod/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `whitesod` 4.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'whitesod'` to `resurrection_bundled_modules()` and
   `'whitesod' => '4.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| forestf | One in X chance, each fight page, to lose a forest fight | int | 8 |
| levellimit | Level a player must have reached to meet the White Screen | int | 5 |

| Preference | Description | Type | Default |
|---|---|---|---|
| whitescreen | Met the White Screen today | bool | 0 |
| encounter | Fight in progress (forest encounter id), view only | viewonly | (empty) |

## Changes from the original
- Version raised from 3.0 to 4.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 4.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/whitesod/whitesod.zip>). Nothing else changed from the tested 4.0.
- Version 4.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 4.0.1.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Level limit off by one:** the check returned no event for `level <= levellimit`, so with the default 5 a level-5
  player never met it, though the setting asks "What level must player be". It is now `level < levellimit`: a player
  at `levellimit` or above meets it.
- The forest event chance was computed (`require_once(...); return whitesod_chance();`, which also passed the
  account id as an extra argument to `get_module_setting()`), which Resurrection refuses at runtime. The event is now
  registered with the plain chance `"return 100;"`, and a new `collect-events` hook gives it, on every draw, the
  chance `whitesod_chance()` gives (0 or 100). It then shares the draw out among the events again exactly as the
  game's `module_collect_events()` does. An event the game has blocked stays at 0.
- **The fight is handed to the forest.** In 1.1.2 the fight ran inside the event (`battle.php` and `fightnav()` while
  `specialinc` was set, with its own creature type `spelingbee`). Resurrection refuses that. Now:
  1. "Fight the WSoD" opens a page that ends the event and stores the White Screen as an ordinary forest fight (type
     `forest`, a fresh encounter id; the original's name, weapon, level, attack, defense and hitpoints), after the
     forest's own check that the player may start a fight. The stored fight is checked again with the forest's
     reader; if either check fails, nothing is stored and the White Screen flickers away (the event ends).
  2. That page has one link, **Fight the WSoD**, to the forest's fight page (`forest.php?op=fight`). From there it is
     a normal forest fight: Fight and Run buttons, specialty skills, each round a POST on the forest's route. This is
     one more click than the original.
  3. Starting the fight costs no forest turn, as in the original.
  4. **The turn theft** is kept: 1 in `forestf`, only while the player has more than 5 forest fights, as in the
     original, which rolled it on every fight page including the first. It is now rolled on the page that starts the
     fight and, through the `battle` hook (only for this fight), on every fight round the forest runs (one roll per
     Fight press, also with the auto-fight buttons). The theft never takes turns below 0.
  5. The White Screen carries 0 gold and 0 experience; the win is settled by the forest (`forestvictory()`), so the
     page adds "You have slain White Screen of Death!" and "You receive 0 total experience!". The module's own win
     runs from the `battle-victory` hook, only for this fight (the `encounter` preference must equal the fight's id):
     the original's text, level × 44 + dragon kills × 4 experience, 250 gold, one forest fight and the news line.
  6. A flawless win gives no extra forest turn (the fight carries the forest's `denyflawless` text; the original's
     win already gives its own turn). The forest's random gem on a win is suppressed through `alter-gemchance`
     (1 in 2147483647, the nearest the forest's roll allows to "never").
  7. The death line ("You have been erased from life. All your gold goes with you.") is the White Screen's win line,
     shown by the forest's defeat page.
- The original's in-event `op=fight` case and its `if ($battle)` block are gone (the forest runs the fight), and so
  are its `blocknav()` calls for the `strigoitower` module's auto-fight links (that module is not on Resurrection, and
  the event no longer has a fight page of its own).
- New hooks: `collect-events` (above), `battle` (the turn theft), `battle-victory`, `battle-defeat` (clears the
  preference), `alter-gemchance` (above) and `creatureportrait` (the card shows the monster portrait). The `newday`
  hook also clears a preference left by a fight that ended another way (e.g. a successful Run), unless that fight is
  still stored. New view-only preference `encounter`.
- The White Screen's `creatureid` is 2147483647, the highest the forest accepts; no real creature has it. Its stats
  are whole numbers and its hitpoints at least 1. The original's `type` key on the enemy is not accepted by the forest
  and is dropped.
- Settings and prefs are cast to integers (they are stored as text); the module is named in every
  `get_module_setting()`/`get_module_pref()`/`set_module_pref()`. `op` is read as text.

## Limits on Resurrection
- **The player can now flee.** The forest's fight always offers Run (1 in 3 succeeds, no reward and no penalty); the
  original had no Run link.
- **Death uses the forest's rules and news.** The player loses all gold (as before) and the `forestexploss` setting's
  percent of experience (10% by default, as the original's 10%). The news line is the forest's ("has been slain in
  the forest by White Screen of Death" with a taunt), not "disappeared behind a White Screen of Death".
- **The win page reads as a forest win** (above), and the forest raises the player to at least 1 hitpoint.
- The turn theft now rolls once per Fight press; with the auto-fight buttons (5, 10 or all rounds in one press) that is
  fewer rolls per round than before, and with single rounds about the same as the original's one roll per page.
- The event chance shown in the module's event list is the registered 100; the chance used is set by the
  `collect-events` hook.
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.

## Original
The unconverted module and its documentation: [`classic-lotgd/whitesod.php`](../../classic-lotgd/whitesod.php),
[`docs/modules/whitesod.md`](../../docs/modules/whitesod.md).
