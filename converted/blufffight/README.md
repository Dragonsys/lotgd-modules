# Bluff Fight

`blufffight.php` · **Category:** Forest Specials · **Version:** 1.0.2 · **Author:** Keith, debugged by DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event (weight 100) in which a man in a Green Dragon costume guards a cave of treasure on a cliff. The player
may climb up or leave. At the cave they can fight, grab some gold and run, or just run. Fighting either makes the
"dragon" give up at once or starts a fight against "The Green Dragon"; either way a win pays gold and gems that grow
with level and dragon kills. Grabbing sets the player's gold to a small amount and hurts them; losing the fight kills.

## Installing on Resurrection
1. Unzip `blufffight.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `blufffight.php` in `modules/` and this README in `docs/blufffight/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `blufffight` 1.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'blufffight'` to `resurrection_bundled_modules()` and
   `'blufffight' => '1.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| chancetofight | Percent chance to have to fight the dragon | 50 |
| maxgold | Max gold × level × ((DKs+1) × 0.5) | 500 |
| mingold | Min gold × level × ((DKs+1) × 0.5) | 100 |
| maxgems | Max gems × level × (DKs+1) | 2 |
| mingems | Min gems × level × (DKs+1) | 1 |
| stolemaxgold | Max gold × level for grabbing | 20 |
| stolemingold | Min gold × level for grabbing | 5 |

One player preference, shown only (not editable):

| Preference | Description | Default |
|---|---|---|
| encounter | The forest encounter id of the costumed dragon fight the player is in (empty when none); set when the fight starts, cleared when it ends | (empty) |

## Changes from the original
- Version raised from 0.9 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/blufffight/blufffight.zip>). Nothing else changed from the tested 1.0.
- Version 1.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 1.0.1.
- Added the entry guard; dropped the closing `?>`.
- Converted the file from Windows-1252 to UTF-8 (a curly apostrophe and an ellipsis in the cave text were not valid
  UTF-8).
- **The fight is handed to the forest.** In 1.1.2 the event ran the fight itself (`battle.php` and `fightnav()` while
  `specialinc` was set, with its own creature type `dragon`). Resurrection refuses that: its forest combat will not run
  while an event is pending, and it only continues stored fights of the forest's own shape. Now, when **Fight** leads
  to a real fight:
  1. The event page ends the event and stores the costumed dragon as an ordinary forest fight (type `forest`, a fresh
     encounter id, the original's name, weapon, level 18, attack and hitpoints), after the forest's own check that the
     player may start a fight (alive, hitpoints above 0, no other fight stored). The stored fight is checked again with
     the forest's own reader; if either check fails, nothing is stored and the player "thinks better of it" and leaves
     instead (new text).
  2. The page shows a new line ("... the Green Dragon rears up to meet you!") and one link, **Fight the Green Dragon**,
     to the forest's fight page (`forest.php?op=fight`): Fight and Run buttons and specialty abilities, each round a
     POST on the forest's own route. The original went straight into the first round with no text of its own.
  3. Starting the fight costs no forest turn, as in the original.
  4. A win or a loss is settled by the forest (`forestvictory()` / `forestdefeat()`). The dragon carries 0 gold and 0
     experience (the original gave no experience). The module's own reward runs from the `battle-victory` hook, only
     for this fight (the preference must equal the fight's encounter id): the man stepping out of the costume, the
     treasure (same formula and settings) and the news line, with the original's texts.
  5. A flawless win gives no extra turn (the original gave none; the dragon's level 18 would otherwise earn one): the
     fight carries the forest's `denyflawless` text. The forest's random gem on a win is suppressed through
     `alter-gemchance` (1 in 2147483647, the nearest the forest's roll allows to "never").
  6. "You have been slain by The Green Dragon!!!" is the dragon's win line, shown by the forest's defeat page.
- **The dragon's defense.** The original set `creaturedefence` (misspelt) from `$session['user']['defence']`, which
  does not exist, so the creature had no `creaturedefense` and 1.1.2 fought it with a defense of 0 (with notices). On
  PHP 8 the read is a warning (fatal on Resurrection) and the forest requires a defense, so it is now what the code
  meant: 1.5 × the player's defense. **This makes the fight harder than it played in 1.1.2.**
- The enemy's own `"type"=>"dragon"` key is dropped (the forest refuses any type but `forest`).
- New hooks: `battle-victory`, `battle-defeat` (clears the preference), `alter-gemchance` (above), `newday` (clears a
  preference left by a fight that ended another way, e.g. a successful Run, unless that fight is still stored) and
  `creatureportrait` (the card shows the dragon portrait, standing in for the dropped `dragon` type).
- The dragon's `creatureid` is 2147483647, the highest the forest accepts; it has no row in the creatures table, so
  modules that look creatures up by id find nothing for it.
- Settings are cast to integers (`''` in arithmetic is a TypeError in PHP 8); gold, gems, damage and the dragon's
  stats are whole numbers. The never-set `$battle` is gone with the battle block. The hook reads the settings by the
  module's name (inside `battle-victory` the most recent module may be another).

## Limits on Resurrection
- **The player can now flee the dragon.** The forest's fight always offers Run (1 in 3 succeeds); the original had
  none. A successful flee ends the fight with no reward and no penalty.
- **Death uses the forest's rules and news.** The original took all gold and posted nothing; now the forest also takes
  the `forestexploss` setting's share of experience (10% by default) and posts its own line ("has been slain in the
  forest by The Green Dragon" with a taunt).
- **The win page reads as a forest win**: after the module's lines it says "You have slain The Green Dragon!" and "You
  receive 0 total experience!".
- Grab and Run can still bring hitpoints to exactly 0 without the player dying, and it still replaces the player's
  gold (as in the original; see the doc's Notes). At 0 hitpoints Resurrection's forest refuses to start a fight until
  the player heals. The doc's balance warning about the large gem rewards still applies.
- The dragon gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the
  original.
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.
- Not translation ready, as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/blufffight.php`](../../classic-lotgd/blufffight.php),
[`docs/modules/blufffight.md`](../../docs/modules/blufffight.md).
