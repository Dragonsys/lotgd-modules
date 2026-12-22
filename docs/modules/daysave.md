# Game Day Accumulation

`classic-lotgd/daysave.php` · **Category:** General · **Version:** 1.5 · **Author:** Exxar, fixes by SexyCook
**Requires:** None
**Source:** daysave0.zip from dragonprime-reborn.ca

## Summary
Lets players bank the game days they miss while offline (up to a cap) and use them later for extra new days.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. It banks missed game days to spend later as extra new days, but the core allows only one new day per game day. Its "New Day" link sends a player who already had today's new day to `newday.php`. There, `resurrection_newday_eligible()` (`lib/newday_daily.php:126-131` in the Resurrection v1.1.0 source) is false once `lastnewday` is today, so the page only says "Your normal New Day is already complete" (`lib/newday_daily.php:199`). Saved days can never be spent.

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
