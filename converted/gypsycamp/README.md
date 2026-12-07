# Gypsy Camp

`gypsycamp.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event: the player wanders into a gypsy camp and picks one of eight activities (bread, water, wine, Spanish
Fly, the blind gypsy, the dancer, Myra's bath, Vlad the scarf buyer). Each is a 50/50 gamble on hitpoints, forest
fights, charm, gold or a 20-round attack/defense buff. Leaving without choosing costs a forest fight.

## Installing on Resurrection
1. Copy `gypsycamp.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'gypsycamp'` to `resurrection_bundled_modules()` and
   `'gypsycamp' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| hpoints | range 1–25 | Hitpoint loss/gain | 2 |
| cpoints | range 1–25 | Charm loss/gain | 2 |

No player preferences.

## Changes from the original
- Version raised from 1.4 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing `?>`.
- The `hpoints` and `cpoints` settings are read as integers.
- Losing a forest fight (Bread, and Return to Forest) and losing charm (the Gypsy Dancer) never go below 0: `turns`
  and `charm` are unsigned, and strict MariaDB refuses a negative value, which killed the page. This is what 1.1.2 on
  non-strict MySQL stored anyway.

## Limits on Resurrection
- As in the original, the Blind Gypsy's and Myra's hitpoint losses have no minimum, so a badly hurt player can be left
  at 0 or fewer hitpoints while still alive. `hitpoints` is a signed column, so this does not throw; it is kept as the
  author wrote it.

## Original
The unconverted module and its documentation: [`modules/gypsycamp.php`](../../modules/gypsycamp.php),
[`docs/modules/gypsycamp.md`](../../docs/modules/gypsycamp.md).
