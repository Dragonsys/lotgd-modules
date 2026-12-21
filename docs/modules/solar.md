# Solar Eclipse

`classic-lotgd/solar.php` · **Category:** Forest Specials · **Version:** 1.5 · **Author:** Robert
**Requires:** None
**Source:** solar.zip from dragonprime-reborn.ca

## Summary
A small forest event: a solar eclipse happens; watching it may give or cost a few turns, ignoring it costs 5 HP.

## Resurrection compatibility
**Not planned for conversion.** A small forest event that only gives or takes a few turns or hitpoints.

## What it does
- Forest event (chance 100). Choices:
  - **Watch the event**: with at least 3 turns, roll 1-7: +2 turns (1/7), -2 turns (2/7), -1 turn (2/7), +1 HP (2/7). With fewer than 3 turns, nothing happens.
  - **Continue On**: the player stumbles and loses 5 HP.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The "Continue On" penalty can drop HP to 0 or below without killing the player or adding any handling.
- `specialinc` is not cleared on the "Continue On" branch, so the next forest page re-enters the event (which then shows its start again).
