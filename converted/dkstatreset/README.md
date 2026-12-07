# DK Stats Reset

`dkstatreset.php` · **Category:** Administrative · **Version:** 1.0.0 · **Author:** MarcTheSlayer

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Lets the admin choose which character fields are kept instead of reset when a player kills the dragon, for example
keeping the mount or charm. Each field set to "No" (do not reset) is preserved through the dragon kill; fields set to
"Yes" are reset as normal. Gold, gems and hitpoints are always reset by the game.

## Installing on Resurrection
1. Copy `dkstatreset.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'dkstatreset'` to `resurrection_bundled_modules()` and
   `'dkstatreset' => '1.0.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
All are `bool`; 1 = reset at a dragon kill, 0 = keep.

| Setting | Description | Default |
|---|---|---|
| race | Reset race? | 1 |
| specialty | Reset specialty? | 1 |
| hashorse | Reset mount? | 0 |
| goldinbank | Reset gold in bank? | 1 |
| companions | Reset companions? | 1 |
| charm | Reset charm? | 0 |
| weapon | Reset weapon? | 1 |
| armor | Reset armour? | 1 |
| defense | Reset defence? | 1 |
| attack | Reset attack? | 1 |
| weaponvalue | Reset weapon value? | 1 |
| armorvalue | Reset armour value? | 1 |
| weapondmg | Reset weapon damage? | 1 |
| armordef | Reset armour defence? | 1 |
| soulpoints | Reset soulpoints? | 1 |
| gravefights | Reset torments? | 1 |
| deathpower | Reset favour? | 1 |
| resurrections | Reset resurrections? | 1 |

## Changes from the original
- Version raised from 0.0.2 to 1.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.

## Limits on Resurrection
- "Reset companions?" has no effect: the dragon kill always empties the companions afterwards.
- As in the original, a field set to "Yes" is also forced to reset, overriding another module that wanted to keep it.
- Keeping attack or defence means the dragon points' bonuses are added on top of the kept value, as on 1.1.2.

## Original
The unconverted module and its documentation: [`modules/dkstatreset.php`](../../modules/dkstatreset.php),
[`docs/modules/dkstatreset.md`](../../docs/modules/dkstatreset.md).
