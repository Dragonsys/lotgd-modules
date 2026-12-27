# Drunk Display

`classic-lotgd/drunkdisp.php` · **Category:** Stat Display · **Version:** 1.2 · **Author:** Hex
**Requires:** drinks (checked at install, not declared)
**Source:** drunkdisp.zip from dragonprime-reborn.ca

## Summary
Shows the player's drunkenness from the core drinks module as a coloured "Sobriety" description in the character stats.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [Stat Panel](statpanel.md) (`statpanel`), replaces it, together with the nine other stat display modules: a new module for Resurrection Enhanced, in [enhanced/statpanel/](../../enhanced/statpanel/README.md).

## What it does
Adds "Sobriety" under Extra Info. The drinks module's `drunkeness` value is divided by 10 and rounded (0–10) to pick one of eleven configurable texts, coloured green (0–3), yellow (4–6) or red (7+). A value of -1 shows the `sober` text. Install refuses if the drinks module is not installed.

## Settings
| Setting | Text shown for drunkenness | Default |
|---|---|---|
| sober | Text for -1 | Stone Cold Sober |
| drunk0 | 0–4 | quite sober |
| drunk1 | 5–14 | barely buzzed |
| drunk2 | 15–24 | fairly buzzed |
| drunk3 | 25–34 | almost drunk |
| drunk4 | 35–44 | barely drunk |
| drunk5 | 45–54 | solidly drunk |
| drunk6 | 55–64 | sloshed |
| drunk7 | 65–74 | hammered |
| drunk8 | 75–84 | wasted |
| drunk9 | 85–94 | really wasted |
| drunk10 | 95–104 | nearly dead |

## Player preferences
None.

## Hooks
- `charstats` – adds the Sobriety line.

## Database & files
None.

## Notes
Values above 104 would index a non-existent `drunk11` setting and show an empty text. `drunkdisp_runevent()` returns an undefined variable but is never called.
