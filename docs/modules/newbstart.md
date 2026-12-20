# Newbie Start

`classic-lotgd/newbstart.php` · **Category:** Administrative · **Version:** Build 1.00 · **Author:** Middleclaw
**Requires:** None
**Source:** newbstart.zip from dragonprime-reborn.ca

## Summary
A one-time starting bonus of gems, gold and favor given at a player's first new day.

## What it does
- At a new day, if the player has not yet received the bonus, they get `gems1` gems, `gold1` gold and `favor1` x 100 favor (deathpower). No message is shown.

## Settings
| Setting | Description | Default |
|---|---|---|
| gems1 | Gems to grant a starting player (0-50) | 5 |
| favor1 | "Resurrections" to grant (x100 favor, 0-25) | 5 |
| gold1 | Gold to grant a starting player (0-50000, step 1000) | 5000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bonus | Has the user received a bonus? | 0 |

## Hooks
- `newday`: grants the bonus once.

## Database & files
None.

## Notes
- Every existing player also gets the bonus on their next new day after install, since the pref defaults to 0.
- The bonus is silent; players are not told.
