# Doom and Gloom

`doomgloom.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** ThricebornPhoenix

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Ramius-themed forest event (weight 100): on a grey road a ghostly carriage approaches, and the player can pray, wait
or run. Praying gives favor, a combat buff, the "Shield of Ramius" or a one-hit "death" buff; waiting leads to a
choice of jumping aside, standing firm or waving the carriage down (lost turns, health, gems, gold or a curse);
running costs a forest fight and may lose favor, give experience, or bring the player face to face with an evil clone
that kills them or must be fought for the "Spectral Sword". On a new day the Sword gives soul points and the Shield a
defense buff.

## Installing on Resurrection
1. Unzip `doomgloom.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `doomgloom.php` in `modules/` and this README in `docs/doomgloom/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `doomgloom` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'doomgloom'` to `resurrection_bundled_modules()` and
   `'doomgloom' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| favorgain | Base favor gained or lost (plus the player's spirits) | 20 |
| favorcheck | Favor at which praying gives favor instead of other things | 250 |
| fnegbuff | Maximum favor for the carriage curse | 50 |
| expgain | Percent of experience gained (1–100) | 5 |
| gems | Upper limit of gems that may be gained (lower limit is 2) | 5 |
| clonefavor | Favor needed to fight the clone instead of dying | 80 |
| death | Power of the one-hit death buff | 9999 |
| sword | Spectral Sword daily soul point bonus? | 1 |
| shield | Shield of Ramius daily defense buff? | 1 |

One player preference, shown only (not editable):

| Preference | Description | Default |
|---|---|---|
| encounter | The forest encounter id of the clone fight the player is in (empty when none); set when the fight starts, cleared when it ends | (empty) |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/doomgloom/doomgloom.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>`.
- **The clone fight is handed to the forest.** In 1.1.2 the event ran the fight itself (`battle.php` and `fightnav()`
  while `specialinc` was set). Resurrection refuses that: its forest combat will not run while an event is pending, and
  it only continues stored fights of the forest's own shape. Now, when the clone wants to fight:
  1. The same page ("It seems to want to fight you!") ends the event and stores the Evil Clone as an ordinary forest
     fight (type `forest`, a fresh encounter id, the original's name, weapon, level, attack, defense and hitpoints),
     after the forest's own check that the player may start a fight (alive, hitpoints above 0, no other fight stored).
     The stored fight is checked again with the forest's own reader; if either check fails, nothing is stored and the
     figure "fades into the grey mist" instead (new text).
  2. Its **Fight!** link now goes to the forest's fight page (`forest.php?op=fight`): Fight and Run buttons and
     specialty abilities, each round a POST on the forest's own route. The original's separate `op=attack` page (which
     built the clone and ran the first round) is gone; the first round is the Fight button on the fight page.
  3. The forest fight spent by **Run away!** is still spent, as in the original; the handed-over fight costs no other.
  4. A win or a loss is settled by the forest (`forestvictory()` / `forestdefeat()`). The clone carries 0 gold and 0
     experience, as in the original. The module's own reward runs from the `battle-victory` hook, only for this fight
     (the preference must equal the fight's encounter id): 7.5% experience and the Spectral Sword (weapon value ×1.1–1.2,
     +1–2 damage and attack) or, if already carried, favor, with the original's texts.
  5. A flawless win gives no extra turn (the original gave none): the fight carries the forest's `denyflawless` text.
     The forest's random gem on a win is suppressed through `alter-gemchance` (1 in 2147483647, the nearest the
     forest's roll allows to "never").
  6. The death text ("Its glowing eyes are the last things you see... stole all of your gold!") is the clone's win
     line, shown by the forest's defeat page.
- The clone's `didsurprise` key is dropped (the forest refuses keys it does not know; in 1.1.2 it was ignored on the
  enemy, so nothing changes).
- New hooks: `battle-victory`, `battle-defeat` (clears the preference), `alter-gemchance` (above) and
  `creatureportrait` (the clone's card shows the spirit portrait); the existing `newday` hook also clears a preference
  left by a fight that ended another way (e.g. a successful Run), unless that fight is still stored.
- The clone's `creatureid` is 2147483647, the highest the forest accepts; it has no row in the creatures table, so
  modules that look creatures up by id find nothing for it.
- **The instant-death branch now kills.** With less than `clonefavor` favor the original said "You have died!", took
  5% experience and set hitpoints to 0, but left `alive` set (see the doc's Notes), so its "Go to the Shades" link sent
  the player back to the village alive at 0 hitpoints. It now sets `alive` to false as well.
- Unsigned columns (strict MariaDB refuses a negative value): forest fights lost by jumping aside or running, and favor
  lost by running, stop at 0 (1.1.2 on MySQL stored 0 too); favor gains are also kept at 0 or more.
- Settings and `spirits` are cast to integers (`''` in arithmetic is a TypeError in PHP 8). Weapon and armor values,
  hitpoint loss, experience, gold, gems and buff damage are whole numbers (no float-to-int deprecation).
- The hook reads `favorgain` by the module's name (inside `battle-victory` the most recent module may be another).

## Limits on Resurrection
- **The player can now flee the clone.** The forest's fight always offers Run (1 in 3 succeeds); the original had
  none. A successful flee ends the fight with no reward and no penalty.
- **Death uses the forest's rules and news.** The original took all gold and nothing else; now the forest also takes
  the `forestexploss` setting's share of experience (10% by default) and posts a news line ("has been slain in the
  forest by Evil Clone" with a taunt).
- **The win page reads as a forest win**: after the module's lines it says "You have slain Evil Clone!" and "You
  receive 0 total experience!" (the module's reward is shown by its own line).
- The 7.5% experience reward is computed when the fight ends, as in the original.
- The clone gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the
  original.
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.
- The Spectral Sword and Shield of Ramius are still recognised only by their exact coloured names.

## Original
The unconverted module and its documentation: [`classic-lotgd/doomgloom.php`](../../classic-lotgd/doomgloom.php),
[`docs/modules/doomgloom.md`](../../docs/modules/doomgloom.md).
