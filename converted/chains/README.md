# Chains from the Shades

`chains.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Gary Hartzell

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
On a new day right after being resurrected (spirits below -2), a player has a `chance`% (default 25) of rising from
the Shades wrapped in chains: the "Wrapped in Chains" buff multiplies their attack by 0.7 and defence by 0.9 for
`roundsinchains` rounds.

## Installing on Resurrection
1. Unzip `chains.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `chains.php` in
   `modules/` and this README in `docs/chains/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `chains` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'chains'` to `resurrection_bundled_modules()` and
   `'chains' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| chance | Percent chance of rising in chains | 25 |
| roundsinchains | Rounds the chains last | (none; set it after installing) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/chains/chains.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- `chance` and `roundsinchains` are cast to integers.
- **Behaviour fix:** Resurrection refuses a buff whose rounds are not -1 or 1 to 100000, and the new day page would
  die. While `roundsinchains` is unset (or 0, or below -1) no chains are applied and no message is shown; in 1.1.2
  such a buff did little or nothing (the doc's Notes). A value above 100000 is held at 100000. -1 (until removed) works.

## Limits on Resurrection
- Set `roundsinchains` after installing, or the module does nothing.

## Original
The unconverted module and its documentation: [`classic-lotgd/chains.php`](../../classic-lotgd/chains.php),
[`docs/modules/chains.md`](../../docs/modules/chains.md).
