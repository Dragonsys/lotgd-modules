# Praying to Ramius

`classic-lotgd/pray.php` · **Category:** Graveyard Specials · **Version:** 0.1 · **Author:** Steve McCorry, cleaned by Chris Vorndran
**Requires:** None
**Source:** pray.zip from dragonprime-reborn.ca

## Summary
A graveyard random event where a dead player may pray to Ramius for favor, with a one-in-three chance of losing favor instead.

## Resurrection compatibility
**Not planned for conversion.** It is a graveyard event that only gives or takes a little favor.

## What it does
- Graveyard event, weight 100.
- Choices: **Pray to Ramius** or **Be on your merry way** (nothing happens).
- Praying: 2 in 3 chance to gain `favor` (default 10) favor; 1 in 3 chance to lose `favor` favor, or all favor if the player has no more than that.
- No daily limit beyond how often the event fires.

## Settings
| Setting | Description | Default |
|---|---|---|
| favor | Favor gained or lost by praying | 10 |

## Player preferences
None.

## Hooks
- Event hook `graveyard` (weight 100).

## Database & files
None.

## Notes
- The settings title row is written `"Pray Settings, title"` (space after the comma); it still displays as a heading in most versions.
