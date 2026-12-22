# PdV - Erzieherin

`classic-lotgd/pdverzieherin.php` · **Category:** Der Platz der Voelker · **Version:** 1.0 · **Author:** Oliver Wellinghoff
**Requires:** wettkampf (Platz der Voelker)
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
German festival stall where a governess teaches manners: players trade gems for charm points, up to 250 charm. Text is German only.

## Resurrection compatibility
**Not planned for conversion.** The governess's stall stays unconverted.

## What it does
- Appears as a stall on the Platz der Voelker during a festival when the daily roll against `chance` succeeds (or when `appear` is forced on).
- Each lesson costs `preis` gems (default 1), doubled once charm is 150 or more, and gives +1 charm.
- At most 3 lessons per day. At 250 charm she has nothing more to teach.
- Install prints a note: charm above 250 must come from elsewhere (Cedrick), whose price should be set to (governess price x 2) + 1.

## Settings
| Setting | Description | Default |
|---|---|---|
| chance | Chance (%) the stall appears during a festival | 100 |
| appear | Stall is present now | 0 |
| preis | Gems per lesson (1-5; doubled from 150 charm) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| teilnahme | Lessons taken today (max 3, view only) | 0 |

## Hooks
- `pdvstände`: registers the stall.
- `newday`: resets `teilnahme`.

## Database & files
No tables. Code in `modules/pdverzieherin/`.

## Notes
- Unlike the other PdV stalls, this module registers no `newday-runonce` hook, so it never rolls `appear` itself; it only shows when `appear` is set manually (or by another module).
- `pdverzieherin_unterricht.php` reads the gem price with `$_GET[subop]` (bare word, fatal on PHP 8). The price comes from the URL; changing it is blocked only by core's forced navigation. The lesson page never checks the 250 cap again.
- The hook-name umlaut (`pdvstände`) is Latin-1 in the source; see pdvapfelschuss for the file-name encoding issue (this module compares the name in code rather than including a file, so it is not affected).
