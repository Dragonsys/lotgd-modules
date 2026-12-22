# PdV - Begegnungen

`classic-lotgd/begegnungen.php` · **Category:** Der Platz der Voelker · **Version:** 1.0 · **Author:** Michael Jandke
**Requires:** wettkampf 1.0
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
Random flavour encounters ("Begegnungen") on the Platz der Völker, the festival square of the German skills/competition system. Text is German only.

## Resurrection compatibility
**Not planned for conversion.** I'm not bringing the Begegnungen encounters across.

## What it does
- When the Platz der Völker page is shown (not on commentary scrolling, refresh or posting), with `pdvchance` percent (default 25) it prints a "~~ Etwas Besonderes! ~~" box with one random scene.
- During a festival (`pdv-desc`): 16 scenes, e.g. elves going to the archery contest, trolls leaving the mud pool, a pickpocket, a famous competitor parading. One scene gives the player 1 gold.
- Outside a festival (`pdv-desc-keinfest`): 10 scenes, e.g. children shouting how many days until the next festival (read from the `wettkampf` setting `tage`), cleaners, repairs.

## Settings
| Setting | Description | Default |
|---|---|---|
| pdvchance | Percent chance of an encounter on the square | 25 |

## Player preferences
None.

## Hooks
- `pdv-desc`: festival encounters.
- `pdv-desc-keinfest`: off-festival encounters.

## Database & files
None.

## Notes
- The file header carries the fertigkeiten licence terms: changes must be published and the authors ask for an email naming the server that uses the system.
