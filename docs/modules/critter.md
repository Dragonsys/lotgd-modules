# Critter

`classic-lotgd/critter.php` · **Category:** Forest Specials · **Version:** 0.3 · **Author:** Rowne-Wuff Mastaile
**Requires:** None
**Source:** critter-098.zip from dragonprime-reborn.ca

## Summary
A short forest event where a shifting, many-coloured "Wolf" either ignores the player, or knocks them out and trades experience for a hit-point boost and gems. The author calls it a social experiment.

## What it does
- Forest event with chance 100. No player choices; the outcome is decided immediately:
  - A random number 1–`critterrnd` (default 600) is rolled. If the player's experience is not above it, the Wolf says "you have nothing I need" and leaves.
  - Otherwise, with a 1-in-`critteresc` chance (default 1 in 10) the player sees through the illusion and runs, gaining `maxhitpoints × critterhit ÷ 3` temporary hit points.
  - Otherwise the player passes out and loses `experience × critterexp` (default 30%), gains `maxhitpoints × critterhit` hit points (default 80%) and `level × crittergem` gems (default level × 0.2, rounded).
- The hit-point "boost" is simply added to current hit points and lasts until healed/new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| critterexp | Experience cost (fraction of current experience) | 0.3 |
| critterhit | Temporary hit point boost (fraction of max hit points) | 0.8 |
| crittergem | Gems found (× level) | 0.2 |
| critterrnd | Only affects players with experience above a random 0–N | 600 |
| critteresc | Player has a 1 in N chance of escaping | 10 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.

## Database & files
None.

## Notes
- The file opens with the short tag `<?`. On servers with `short_open_tag` off (the default in modern PHP configs), the module source is printed as text instead of being run.
- The settings are declared as `int` but default to fractions; saving the settings page may round them to whole numbers depending on how the editor handles `int` (e.g. 0.3 becoming 0).
- No daily limit: it can trigger repeatedly at chance 100.
