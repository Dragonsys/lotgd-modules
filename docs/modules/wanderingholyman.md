# The Wandering Holy Man

`classic-lotgd/wanderingholyman.php` · **Category:** Forest Specials · **Version:** 1. · **Author:** Jon Jagan, Six
**Requires:** None (uses alignment)
**Source:** wanderingholyman.zip from dragonprime-reborn.ca

## Summary
A forest event where an old holy man asks for donations for an orphan school. Donating raises alignment by an amount depending on how much is given; stealing his pouch lowers it and yields nothing.

## What it does
- Forest event, chance 100.
- A player with no gold just shrugs and moves on.
- Otherwise the options are:
  - **Tell me more**: more story, same choices.
  - **Give 10% of gold**: + `aligngood` alignment (5).
  - **Give 50% of gold**: + `alignbetter` alignment (10).
  - **Give all gold**: + `alignbest` alignment (15).
  - **Steal his pouch**: - `alignbad` alignment (5); the pouch holds only worthless foreign coins.
  - **Leave**: nothing happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| aligngood | Alignment for a small donation | 5 |
| alignbetter | Alignment for a medium donation | 10 |
| alignbest | Alignment for a large donation | 15 |
| alignbad | Alignment lost for stealing | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| holyman | Seen the Holy Man this new day | 0 |

## Hooks
- `newday`: resets `holyman`.
- Event hook `forest` (always 100 via `wanderingholyman_chance()`).

## Database & files
None. Writes the alignment module's `alignment` pref directly.

## Notes
- `holyman` is reset every day but never set, so the event is not limited to once a day.
- Repeated large donations are an easy way to raise alignment (for example to reach valhalla's threshold).
- The donation amounts are fractions of gold and are shown unrounded (e.g. "Give 12.3 gold").
