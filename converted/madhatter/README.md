# The Mad Hatter

`madhatter.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** CortalUX

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A once-a-day forest event with a mad dwarf in a gigantic hat. Edging away is risky: he may knock the player out and
rob them (with a gem left in their shoe), attack, or knock them into a river (a gem, hitpoints set to 5). Attacking
him is a fight against a Mad Hatter with the player's attack and defense and 75% of their maximum hitpoints; winning
heals the player fully and pays 1500-3000 gold. With the optional Haberdasher module, the player can also pay him all
their gold to enlarge their hat.

## Installing on Resurrection
The Haberdasher module (`haberdasher`) is optional and is not part of Resurrection; without it the "Buy a hat.."
choice is simply not offered.

1. Unzip `madhatter.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `madhatter.php` in `modules/`, the `madhatter/` folder in `modules/` and this README in `docs/madhatter/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `madhatter` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'madhatter'` to `resurrection_bundled_modules()` and
   `'madhatter' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Least gold the player needs for the hatter to enlarge the hat (needs haberdasher) | int | 1900 |
| fail | Chance for the hat enlargement to fail (needs haberdasher) | range 1-100 | 20 |

| Preference | Description | Type | Default |
|---|---|---|---|
| hatter | Seen the Mad Hatter today (reset each new day) | bool | 0 |
| encounter | The forest encounter id of the fight the player is in (empty when none); shown only | viewonly | (empty) |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/madhatter/madhatter.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>` at the end of the file. The `madhatter/` folder holds only the
  original `readme.txt`, copied unchanged.
- Removed the colour code from the author text (shown escaped on Resurrection).
- **Event chance.** The forest event chance was computed (`require_once(...); return madhatter_chance();`), which
  Resurrection refuses at runtime. The event is now registered with the plain chance `"return 100;"`, and a new
  `collect-events` hook gives it, on every draw, the chance `madhatter_chance()` gave in 1.1.2 (100, or 0 once seen
  today). It then shares the draw out among the events again exactly as the game's `module_collect_events()` does.
  An event the game has blocked stays at 0.
- **The Haberdasher tie-in** stays guarded by `is_module_active('haberdasher')`, now also on the `hatbuy` step itself.
  The "Buy a hat.." link passed a missing setting (`percent`) as a label argument (the doc's Notes); it is now a plain
  label. Haberdasher's prefs and settings are cast to numbers, and the hat-size formula no longer divides by zero
  (PHP 8 Error) when haberdasher's `sizebase` is 1 or a value is 0: the hat size is then 0.
- **The fight is handed to the forest** (Resurrection refuses a fight inside an event). Attack!, the 3-in-10 attack
  while edging away, and too little gold for a hat each end the event and store the Mad Hatter as an ordinary forest
  fight (level - 1, at least 1; the player's attack and defense; 75% of maximum hitpoints), after the forest's own
  check that the player may start a fight; the stored fight is checked again with the forest's reader. If either
  check fails, nothing is stored and the hatter skips off (the event ends).
  1. The page then has one link, **Fight the Mad Hatter**, to the forest's fight page (`forest.php?op=fight`). This
     is one more click than the original, whose attack ran the first round at once.
  2. Starting the fight costs no forest turn, as in the original.
  3. **Win** (`battle-victory` hook, only for this fight: the `encounter` preference must equal the fight's id): the
     original's text, heal to full, 1500-3000 gold, the news line and the debug log. The hatter carries 0 gold and 0
     experience, so the page also says "You have slain Mad Hatter!" and "You receive 0 total experience!".
  4. A flawless win gives no extra turn (`denyflawless`), and the forest's random gem on a win is suppressed through
     `alter-gemchance` (1 in 2147483647).
  5. **Loss** (`battle-defeat` hook): only clears the preference; the forest kills the player.
  6. The original's in-event `op=fight` and `op=run` steps and the enemy's `"type"=>"madhatter"` key are gone. The
     original also cleared `specialmisc` at the end of the fight; that field belongs to the forest and other modules
     now, and the hatter never used it, so it is left alone.
- New hooks: `collect-events`, `battle-victory`, `battle-defeat`, `alter-gemchance`, `creatureportrait` (humanoid
  portrait). `newday` also clears an `encounter` left by a fight that ended another way (a successful Run). New
  view-only preference `encounter`.
- Settings and prefs are cast to numbers and name the module; `op` is read as text; the first page also answers
  `op=search`; an unknown step ends the event.

## Limits on Resurrection
- **Haberdasher is not part of Resurrection** (and not converted), so the hat purchase never shows unless a working
  `haberdasher` module is installed and active. The tie-in was not tested.
- **Death uses the forest's rules and news.** All gold on hand is lost (as in the original) and the `forestexploss`
  setting's percent of experience (10% by default, the original's fixed 10%). The news line is the forest's ("has
  been slain in the forest by Mad Hatter" with a taunt), not the original's "Gigantic Hat" line.
- **The player can now flee the fight.** The forest's fight always offers Run (1 in 3 succeeds, no reward and no
  penalty); the original refused every Run ("No chance to run!").
- **The win page reads as a forest win** (above).
- The hatter gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the
  original.
- As in the original (the doc's Notes): the river outcome sets hitpoints to 5 even if the player had fewer; a
  successful enlargement sets `hatsize` but not `hatgold`; a failed one with no hat still takes all gold.
- The event chance shown in the module's event list is the registered 100; the chance actually used is set by the
  `collect-events` hook.
- Another module's `alter-gemchance` or `collect-events` hook that runs after this one could change the gem chance or
  the event chances back.

## Original
The unconverted module and its documentation: [`classic-lotgd/madhatter.php`](../../classic-lotgd/madhatter.php),
[`classic-lotgd/madhatter/`](../../classic-lotgd/madhatter/), [`docs/modules/madhatter.md`](../../docs/modules/madhatter.md).
