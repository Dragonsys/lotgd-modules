# Mana Core

`mana.php` · **Category:** Specialties · **Version:** 2.0.1 · **Author:** Thanatos

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A base "mana" resource for other spell modules. It shows current/maximum mana under Vital Info in the character stats
(named by the `mananame` setting), refills mana to the maximum each new day, and every `reqlevels` specialty increments
(normally level-ups) raises the maximum by one. On install it creates an empty `skills` table for companion modules to
fill; this module never reads it or spends mana.

## Installing on Resurrection
1. Copy `mana.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mana` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mana'` to `resurrection_bundled_modules()` and
   `'mana' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| reqlevels | Specialty increments needed for an extra mana point | 10 |
| mananame | Name shown for mana | Mana |

| Preference | Description | Default |
|---|---|---|
| curmana | Current mana | 0 |
| maxmana | Maximum mana | 10 |
| lvlgain | Increments gained toward the next mana point | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mana/mana.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- **Behaviour change:** the `skills` table was created with `TYPE=MyISAM`, which current MySQL and MariaDB reject. On
  1.1.x that failed silently and no table was made; on Resurrection a failed query throws, so installing would fail.
  It is now `ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci` (as the bundled modules make their
  tables), so the table is now actually created. Dropped the trailing `;` inside the SQL strings.
- Cast the mana preferences and the `reqlevels` setting to integers before arithmetic (they are strings).

## Limits on Resurrection
- Uninstalling drops the `skills` table even if another module made or uses it (as in the original).
- The "levels to go" message is off by one (as in the original; kept for balance/behaviour).
- On its own the module only shows and refills mana; it needs a companion spell module (none is on Resurrection).

## Original
The unconverted module and its documentation: [`classic-lotgd/mana.php`](../../classic-lotgd/mana.php),
[`docs/modules/mana.md`](../../docs/modules/mana.md).
