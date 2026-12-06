# Game Day Accumulation

`modules/daysave.php` · **Category:** General · **Version:** 1.5 · **Author:** Exxar, fixes by SexyCook
**Requires:** None
**Source:** daysave0.zip from dragonprime-reborn.ca

## Summary
Lets players bank the game days they miss while offline (up to a cap) and use them later for extra new days.

## What it does
- At each new day the module compares the current game time with the day after the player's last logout/new day. Every full game day missed is added to the player's pool, up to `maxpool` (default 6). Brand-new players start with 0.
- While the pool is above 0, a "Saved Days → New Day" link appears in the village, the shades, and (with the `jail` module) the jail. Confirming spends one saved day and sends the player to `newday.php`.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxpool | Maximum number of saved days | 6 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| pool | Number of saved days | 0 |
| lastlognewday | Game time of the next new day after logout | 0 |

## Hooks
- `newday` – adds missed days to the pool.
- `player-logout` – records the next new-day time.
- `village`, `shades`, `injail` – "New Day" link when days are saved.

## Database & files
None.

## Notes
- Saved new days give full new-day benefits (turns, interest, etc.), which is a significant boost for players who log in rarely; tune `maxpool` accordingly.
- The singular/plural word is inserted into the translatable text with `$day`, so translations see several variants of the same sentence.
