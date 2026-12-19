# Bladder

`bladder.php` · **Category:** PQcomp · **Version:** 3.0 · **Author:** Lonny Luberts

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Gives every character a bladder that fills with each new day and shows as a percentage in the "Vital Info" stats. From 20 it warns the player in the village
("You have to go potty really bad!"), sometimes with a "does the peepee dance" line in the village talk. Above 24 the player wets themselves in the village
(charm -2, a news line, the bladder drops to -2); above 20 at the new day they wet the bed instead. The bundled outhouse module empties the bladder when it was used.
With the inn toilet setting on, the inn has "The Head", where a player can use the toilet once a day.

## Installing on Resurrection
1. Copy `bladder.php` into the game's `modules/` folder. Copy the `assets/bladder` folder into the game's `assets/` folder.
2. Resurrection only installs modules on its bundled list. Add `'bladder'` to `resurrection_bundled_modules()` and
   `'bladder' => '3.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| newday | How much the bladder fills at each new day | 2 |
| inntoilet | Add a toilet ("The Head") to the inn | 0 |

| Preference | Description | Default |
|---|---|---|
| bladder | The bladder level | 0 |
| emptied | The bundled outhouse emptied the bladder today | 0 |
| usedouthouse | The player used the inn toilet today | 0 |
| danced | The peepee dance was shown today | 0 |

## Changes from the original
- Version raised from 2.01 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard, and the author's colour codes were taken out of the author line.
- The setting for how much the bladder fills at a new day was never read (the original always added 2). It is now used, and its default is 2, so the game plays as the original did.
- The inn toilet is a page with a POST button and the game's tokens, usable once a day; a form sent twice, made by hand or sent after the bladder changed is refused. The "used today" flag is cleared at the new day
  (the original never cleared it, so a player could use the toilet only once ever). A drunk player who uses it loses a tenth of the drink level (the bundled `drinks` module's preference), as the original did.
- The bar in the stats uses the game's stat bar classes instead of an inline-styled table; the large text uses the game's presentation helper instead of `<big>`.
- The peepee dance line is written through the game's commentary function (the original wrote a raw SQL row with no table prefix) and is shown at most once a day.
- Charm cannot drop below 0. The odor module's smell (+5) is added only when that module is active.
- The inn toilet has its own banner picture (`assets/bladder/scene.webp`), shown through the game's `scene` hook (Resurrection Enhanced 1.8.0 or later).

## Limits on Resurrection
- The original filled the bladder from food and drink in other modules (`usechow`, the house kitchen and others) that Resurrection does not have; without them the bladder grows only by the new day setting.
  The bundled `drinks` and `outhouse` modules work with it. On its own the module adds little to play.
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).

## Original
The unconverted module and its documentation: [`modules/bladder.php`](../../modules/bladder.php),
[`docs/modules/bladder.md`](../../docs/modules/bladder.md).
