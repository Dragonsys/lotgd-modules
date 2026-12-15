# Mini Bosses

`miniboss.php` · **Category:** Forest · **Version:** 6.0.2 · **Author:** DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Once per dragon kill, a player who reaches a set level (default 10) must defeat a "Mini Boss" before training on. Until
then the training master's link in the village is replaced by a Bluspring page that sends the player to the forest,
the Green Dragon cannot be sought, and the forest offers "Seek the <colour> <monster>". A player who has enough
experience to level up is attacked by the boss as soon as they enter the village. The boss's kind changes every ten
dragon kills (ten configurable monsters with their own weapon and hitpoint, attack and defence multipliers) and its
colour with the last digit of the dragon kills. Beating it gives experience and a news line; losing kills the player.

## Installing on Resurrection
1. Copy `miniboss.php` and the `miniboss/` folder into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `miniboss` 6.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'miniboss'` to `resurrection_bundled_modules()` and
   `'miniboss' => '6.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| level | Level at which the player must face the Mini Boss | 10 |
| monster1-10 | The kind of monster for dragon kills 0-10, 11-20, ... 91+ | Werewolf, Centaur, Unicorn, Cyclops, Golem, Troll, Giant, Vampire, Titan, Flying Drake |
| weapon1-10 | Each monster's weapon | his Deadly Claws, ... Flaming Breath |
| exp1-10 | Experience lost on a defeat (%) — **not used on Resurrection** (see Changes) | 6-15 |
| hp1-10 | Boss hitpoints as a multiple of the player's maximum hitpoints | 1.0-1.4 |
| att1-10 | Boss attack as a multiple of the player's attack | 0.9-1.5 |
| def1-10 | Boss defence as a multiple of the player's defence | 1.0-1.4 |

| Preference | Description | Default |
|---|---|---|
| miniboss | Mini Boss this dragon kill: No, Yes (beaten), Lost (lost today) | No |
| encounter | The forest encounter id of the boss fight in progress (empty when none); shown only | (empty) |

## Changes from the original
- Version raised from 5.03 to 6.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 6.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/miniboss/miniboss.zip>). Nothing else changed from the tested 6.0.
- Version 6.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 6.0.1.
- Added the entry guard to both files; dropped the closing `?>`. The support file is included with `__DIR__`.
- **The fight is handed to the forest.** The original ran the fight on its own page (`battle.php`, `fightnav()` on
  `runmodule.php`), which Resurrection does not allow; a loss there can be a forest death, so the 9c pattern carries
  it:
  1. "Seek the ..." opens the encounter page ("Are you ready?") with a **Yes** button, and the village's forced
     encounter page has a **Fight the ...** button. Each is a form with a one-use action token. The POST, in
     `resurrection_player_mutation()`, checks that the boss is due, then stores the boss as an ordinary forest fight
     (type `forest`, a fresh encounter id, `creatureid` 2147483647) after the forest's own check that a fight may
     start, checks the stored fight again with the forest's reader, and goes to the forest's fight page. If either
     check fails nothing is stored and `resurrection_refuse_page()` offers the way back to the forest.
  2. From there it is a normal forest fight: Fight and Run buttons, specialty skills, automatic fighting, each round
     a POST on the forest's route.
  3. Starting the fight costs no forest turn, as in the original.
  4. The boss carries 0 gold and 0 experience. On a win the `battle-victory` hook (only for this fight: the
     `encounter` preference must equal the fight's id) marks the boss beaten, adds the news line, prints
     "You've killed the ...!!" and the original's "Defeated!" page text, and pays the original's experience
     (level × 7-10, plus 4 per dragon kill) — the original's separate "finish" page, which paid it on a GET, is gone.
     The forest then adds "You have slain ...!" and "You receive 0 total experience!".
  5. A flawless win gives no extra turn (the fight carries `denyflawless`), and the forest's random gem is suppressed
     through `alter-gemchance`, as the original gave neither.
  6. On a loss the `battle-defeat` hook marks the boss Lost. The death is the forest's: the boss's win line
     ("You have been defeated by a ... You have died."), all gold on hand lost, the forest's experience loss
     (`forestexploss`, 10% by default) and the forest's news line ("has been slain in the forest by ..."). The
     original's own news line and per-boss experience loss (`exp1`-`exp10`) are not applied, so the player does not
     pay twice; those settings are kept but unused, and their labels say so.
  7. New hooks: `battle-victory`, `battle-defeat`, `alter-gemchance`, `creatureportrait` (the boss's card shows the
     "monster" portrait), and the `newday` hook also clears an `encounter` preference left by a fight that ended
     another way (a successful Run), unless that fight is still stored. New view-only preference `encounter`.
- **Boss hitpoints from maximum hitpoints.** The original used the player's current hitpoints, so a hurt player met a
  weaker boss. Attack, defence and hitpoints are whole numbers, hitpoints at least 1.
- **The Lost flag no longer opens training.** In the original, after losing (flag Lost) none of the blocks applied
  until the next new day, so a player resurrected the same day could train and seek the Green Dragon without beating
  the boss. Now training and the dragon stay blocked until the boss is beaten; while the flag is Lost the boss is not
  offered (no "Seek" link, no forced attack in the village) and Bluspring's page adds "You fought it today and lost.
  Rest, and seek it out again tomorrow." The next new day sets the flag back to No, as before.
- **Without the Cities module** the replacement "Bluspring's Warrior Training" link shows in the village. The original
  compared the location with the `cities` module's `homecity` preference, which without that module is empty, so the
  training link just disappeared.
- The village's forced attack only redirects a player who is alive, has hitpoints and has no event or fight pending
  (otherwise the fight could not start and the player would be sent back and forth).
- The 5th boss's settings title said "6th MiniBoss"; it says "5th MiniBoss" now.
- Setting labels lost their colour codes (a label must not hold colour codes). `att6`'s default (0.9) was below its
  own range (1.0-2.5), so the settings page could not be saved; its range now starts at 0.5.
- The boss number and colour are computed with integers (`ceil()`, `%`), and every setting is cast (strings on PHP 8).
- The page's `op` is checked (`enter`, `traintoboss`, `forcedfight`, `attack`); anything else is refused. The
  training page no longer calls `page_header()` twice.
- `miniboss_run()`'s undefined `$battle` (a warning, fatal on Resurrection) is gone with the in-page fight.
- The `exp1`-`exp10` labels end in "(not used on Resurrection)": Resurrection's settings page shows no notes, so the
  settings note alone was never seen (found in live testing).

## Limits on Resurrection
- **The player can now flee the boss.** The forest's fight always offers Run (1 in 3 succeeds, no penalty); the
  original offered none. After a successful Run the boss is still due and can be sought again.
- **Training block:** the module blocks the training link (`train.php`) in the village with `blocknav()`, as before.
  Resurrection's truant check (`automaster`: a player with enough experience for two levels is sent to
  `train.php?op=autochallenge` by the village itself, before any module hook) still sends such a player to the master,
  as in 1.1.2.
- The forced village attack fires when the player has more experience than the next level needs, as in the original.
- The boss gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as the original
  built it directly.
- The win page reads as a forest win (above), and the forest raises a player left at 0 hitpoints to 1.
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.

## Original
The unconverted module and its documentation: [`modules/miniboss.php`](../../modules/miniboss.php),
[`modules/miniboss/`](../../modules/miniboss/), [`docs/modules/miniboss.md`](../../docs/modules/miniboss.md).
