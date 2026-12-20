# Coin Flip

`coinflip.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Jeffrey Riddle

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event where a little dwarf offers the player a coin-flip bet for a fixed amount of gold (`goldbetamount`,
5000 by default). If the player plays, they win that much gold with a `coinflipchance`% chance (50% by default) and
lose it otherwise. Declining just earns a taunt.

## Installing on Resurrection
1. Unzip `coinflip.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `coinflip.php` in `modules/` and this README in `docs/coinflip/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `coinflip` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'coinflip'` to `resurrection_bundled_modules()` and
   `'coinflip' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| coinflipchance | Chance the player will be right (%) | range 1-100 | 50 |
| goldbetamount | How much the player must wager to play | range 250-10000, step 250 | 5000 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/coinflip/coinflip.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast both settings to integers (settings are strings; gold must stay an integer).
- **Behaviour fix:** the event now ends after the player plays or declines (`specialinc` is cleared). In the original
  it never ended, so the player stayed in the event and could repeat the bet forever (listed in the doc's Notes).
- **Behaviour fix:** a player who does not have the wager is now turned away ("No gold, no game!") with no change to
  their gold. In the original, losing took the wager anyway and could leave the player with negative gold (listed in
  the doc's Notes).
- The two play outcomes are now `if`/`elseif` with the new gold check; `and` became `&&`. Same results otherwise.
- Losing the bet keeps gold at 0 or more (`max(0, ...)`): `gold` is unsigned and strict MariaDB refuses a negative value. The new gold check already prevents it; this is a safeguard.

## Limits on Resurrection
- None known. The Yes/No choices stay GET links, as the bundled random events' do.

## Original
The unconverted module and its documentation: [`classic-lotgd/coinflip.php`](../../classic-lotgd/coinflip.php),
[`docs/modules/coinflip.md`](../../docs/modules/coinflip.md).
