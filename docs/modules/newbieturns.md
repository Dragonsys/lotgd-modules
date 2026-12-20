# Newbie Turns

`classic-lotgd/newbieturns.php` · **Category:** General · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None
**Source:** newbieturns.zip from dragonprime-reborn.ca

## Summary
Gives players extra forest turns during their first days (since the last dragon kill), tapering off each day.

## What it does
- At each new day, while the player's age (days since last DK) is at most `extradays`, they get extra turns and a message.
- The first grant is `extraturns`; afterwards each day's grant is `extraturns - extraturns x age / 10` (stored in `yesterday`), so with defaults it falls by 2 per day from 20 to 0 over 10 days.

## Settings
| Setting | Description | Default |
|---|---|---|
| extraturns | How many extra turns per day? | 20 |
| extradays | For how many days? | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| yesterday | Turns granted for the next day | 0 |

## Hooks
- `newday`: grants the turns.

## Database & files
None.

## Notes
- Applies after every dragon kill, not only to new accounts, since age resets.
- The taper always divides by 10. If `extradays` is above 10 the stored value becomes 0 (which resets to the full `extraturns`) and then negative, which subtracts turns.
- Leaves `debug()` calls in the newday hook.
- Also runs on resurrection new days.
