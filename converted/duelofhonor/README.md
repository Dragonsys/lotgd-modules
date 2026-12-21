# Duel of Honor

`duelofhonor.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** Eth

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: an offended young nobleman slaps the player and demands a duel. Refusing makes him run off. The duel
is a fight against an "Insolent Noble" of the player's level, with the player's maximum hitpoints and attack and
defense from a fixed table. Winning lets the player spare him (a gem and level × 15 experience) or kill him (level × 35
gold and a 50% chance of a gem, no experience). Once the player has spared or killed him, the event does not come back
until the next new day. With the Alignment Core module, sparing raises alignment and killing lowers it.

## Installing on Resurrection
The Alignment Core (`alignment`) is optional; without it, alignment is simply not changed.

1. Unzip `duelofhonor.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `duelofhonor.php` in `modules/` and this README in `docs/duelofhonor/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `duelofhonor` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'duelofhonor'` to `resurrection_bundled_modules()` and
   `'duelofhonor' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| findchance | Chance of encountering the noble | 60 |
| aligngood | Alignment gained for sparing him (needs alignment) | 1 |
| alignbad | Alignment lost for killing him (needs alignment) | 1 |

| Player preference | Description | Default |
|---|---|---|
| dueled | Dueled the noble today (reset each new day) | No |
| encounter | The forest encounter id of the duel the player is in (empty when none); shown only | (empty) |
| conceded | The noble has conceded and waits for Spare or Dispatch; shown only | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/duelofhonor/duelofhonor.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 2.0.1.
- Added the entry guard; removed the closing `?>`.
- `case forest:` (an undefined constant, an Error on PHP 8) is now `case "forest":`.
- **The event chance.** 1.1.2 registered a computed chance (`duelofhonor_test()`: `findchance`, or 0 once dueled
  today), which Resurrection refuses. The event is registered with `return 60;`, and a new `collect-events` hook sets
  its chance to `duelofhonor_test()`'s value and normalises every event's share again exactly as the game does, so
  `findchance` and the once-a-day rule work as before.
- **The duel is handed to the forest.** In 1.1.2 the event ran the fight itself (`battle.php` and `fightnav()` while
  `specialinc` was set). Resurrection refuses that. Now:
  1. "Duel Him!" opens a page that ends the event and stores the noble as an ordinary forest fight (type `forest`, a
     fresh encounter id; the original's name, weapon, level, hitpoints and table attack and defense), after the
     forest's own check that the player may start a fight. The stored fight is checked again with the forest's
     reader; if either check fails, nothing is stored and the noble is called away by his father (the event ends).
  2. That page has one link, **Fight the Noble**, to the forest's fight page (`forest.php?op=fight`), where each round
     is a POST on the forest's route. This is one more click than the original, whose "Duel Him!" ran the first round
     at once.
  3. Starting the duel costs no forest turn, as in the original.
  4. The noble carries 0 gold and 0 experience (the original paid nothing for the fight itself). The win is settled by
     the forest, so the page adds "You have slain Insolent Noble!" and "You receive 0 total experience!" before the
     choice.
  5. **Spare and Dispatch come from the `battle-victory` hook**, only for this fight (the `encounter` preference must
     equal the fight's id): it prints the noble's surrender, sets the `conceded` preference, sets `specialinc` back to
     this event and adds the **Spare Him** and **Dispatch Him** links (`forest.php?op=spare` / `op=dispatch`); the
     forest adds no links of its own while an event is pending. Those pages pay the original's rewards. They act only
     while `conceded` is set, and clear it, so the reward cannot be taken twice.
  6. A flawless win gives no extra turn (the fight carries the forest's `denyflawless` text). The forest's random gem
     on a win is suppressed through `alter-gemchance` (1 in 2147483647, the nearest the forest's roll allows to
     "never").
  7. The death text ("Having underestimated the young noble's dueling skill... he dispatches you") is the noble's win
     line, shown by the forest's defeat page.
- The original's in-event `op=fight` and `op=run` steps are gone (the forest runs the fight), and so is the enemy's
  `"type"=>"forest"` key, which the forest's reader refuses on a module-built fight.
- The attack and defense tables have 15 entries (levels 0-14); a level-15 player read an undefined key (a warning,
  which stops the page on Resurrection). Level 15 now uses the last entry (attack 29, defense 22).
- New hooks: `collect-events` (above), `battle-victory`, `battle-defeat` (clears the preference), `alter-gemchance`,
  and `creatureportrait` (the noble's card shows the humanoid portrait). `newday` also clears an `encounter` left by
  a duel that ended another way (a successful Run), unless that fight is still stored. New view-only preferences
  `encounter` and `conceded`.
- **Alignment is optional and read through the converted Alignment Core.** Only with `alignment` active does the
  module load `modules/alignment/func.php` and store `get_align()` + `aligngood` or - `alignbad`. The settings are
  cast to integers.
- The experience and gold rewards are whole numbers (`round()` returned a float).
- An event page with an unknown step ends the event instead of leaving it pending with no links.
- The `readme.txt` support file is not included: it only said to drop the module into `modules/`, which this README
  covers.

## Limits on Resurrection
- **A lost duel is always death.** In the original a loss killed the player only half the time (losing all gold);
  the other half the noble helped the player up at 1 hitpoint, at the cost of one forest fight. The forest's defeat
  always kills, and no hook can stop it, so that kinder half is gone.
- **Death uses the forest's rules and news.** The player loses all gold (as in the original's death) and the
  `forestexploss` setting's percent of experience (10% by default; the original took none). The news line is the
  forest's ("has been slain in the forest by Insolent Noble" with a taunt), not "dueled a young noble in the forest
  today and lost!".
- **The player can now flee the duel.** The forest's fight always offers Run (1 in 3 succeeds, no reward and no
  penalty); the original refused every Run ("the nobleman blocks your way!"). A player who flees has not dueled, so
  the noble can come back the same day, as after a refusal in the original.
- **The win page reads as a forest win** (above), and the forest raises the player to at least 1 hitpoint.
- The noble gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the
  original, which built him directly.
- Spare and Dispatch after a won fight are read from the game's code (the forest adds no links while an event is
  pending) and not yet tested live.
- Another module's `alter-gemchance` or `collect-events` hook that runs after this one could change the gem chance or
  the event chances back.

## Original
The unconverted module and its documentation: [`classic-lotgd/duelofhonor.php`](../../classic-lotgd/duelofhonor.php),
[`classic-lotgd/duelofhonor/`](../../classic-lotgd/duelofhonor/), [`docs/modules/duelofhonor.md`](../../docs/modules/duelofhonor.md).
