# Dr. Paprika MD

`classic-lotgd/drpap.php` · **Category:** Village · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** drpap.zip from dragonprime-reborn.ca

## Summary
A village shop where players can pay to switch their character's gender, a limited number of times.

## What it does
- "Dr Paprika's Office" appears in the market section of the village set by `paploc`, for players with at least `dk` (default 5) dragon kills.
- The lobby leads to the doctor's room and a waiting room with its own commentary area ("drpap").
- The operation costs `gold` (default 5000) and `gems` (default 10). It flips the player's sex, recalculates the DK title for the new gender and updates the display name, and increments the player's `count`.
- After `times` (default 2) operations the receptionist refuses service. The count never resets unless `reset` is on, in which case it is cleared at each dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| times | How many times users may visit Dr Paprika | 2 |
| reset | Does the count reset at DK? | No |
| paploc | Village where the office is | game's village name |
| dk | DKs needed before this is available | 5 |
| gold | Cost in gold | 5000 |
| gems | Cost in gems | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| count | Times this person changed gender | 0 |

## Hooks
- `village` – office nav in the market section.
- `changesetting` – follows a village rename.
- `dragonkilltext` – resets `count` if `reset` is on.
- `moderate` – adds "Dr Paprika's Waiting Room" to the commentary moderation list.

## Database & files
Uses the `commentary` table (section `drpap`); uninstall deletes those comments.

## Notes
The confirm step (`dec=yes`) does not check money or the visit limit again; it trusts that the nav is only offered when the player qualifies.
