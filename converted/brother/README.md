# Brothers in Arms

`brother.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event where an old wandering warrior challenges the player to a game of chess. Playing gives one of eight
outcomes: full healing, a "Wandering Warrior" attack buff of three strengths, a robbery, a pike in the back, a sudden
death, or a share of gold from a raid on the old man. Declining earns a rock to the head and the loss of one
experience point.

## Installing on Resurrection
1. Unzip `brother.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `brother.php`
   in `modules/` and this README in `docs/brother/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `brother` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'brother'` to `resurrection_bundled_modules()` and
   `'brother' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| mingold | Least gold lost to or gained from the old warrior | range 0-50 | 10 |
| maxgold | Most gold lost to or gained from the old warrior | range 20-150 | 50 |

No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/brother/brother.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The robbery check `gold >= gold - $gold` was always true, so the player was always robbed, even of gold they did
  not have (a negative value, which Resurrection's strict database refuses for the unsigned `gold` column, so the page
  would die). It is now `gold >= $gold`, as the following branches intend: a player with enough gold loses gold; one
  without enough loses a gem if they have one, else 1-5 charm.
- The gem branch decremented `$session['user']['gem']`, a key that does not exist (a fatal warning on Resurrection); it
  now takes the gem from `gems`.
- The charm loss stops at 0, and the decline's experience loss stops at 0 (unsigned columns).
- The stalemate's pike wound now leaves the player at 1 hitpoint at least. 1.1.2 could leave a living player at 0 or
  below, and Resurrection's forest refuses every fight to a living player without hitpoints.
- `mingold`/`maxgold` and the rolled gold are cast to integers.

## Limits on Resurrection
- As in the original, the "win in under 7 moves" outcome (1 in 8 games) kills the player without warning (no gold or
  experience loss) and links to the Shades.
- Because of the fixed robbery check, players with less gold than the roll now lose a gem or charm instead of all their
  gold. This is what the original's code was written to do, but it never ran on 1.1.2.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/brother.php`](../../classic-lotgd/brother.php),
[`docs/modules/brother.md`](../../docs/modules/brother.md).
