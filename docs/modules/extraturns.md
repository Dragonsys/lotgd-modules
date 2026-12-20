# Extra Turns

`classic-lotgd/extraturns.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Turock
**Requires:** None
**Source:** extraturns.zip from dragonprime-reborn.ca

## Summary
Hunter's Lodge item: players spend donation points on "vials" of 10 extra forest fights, stored and used from the forest whenever they like.

## What it does
- **Lodge**: "10 Extra Turns (`cost` points)" – confirm to buy; adds 10 to the player's stored extra turns and spends `cost` donation points (default 25).
- **Forest**: if the player has stored turns, "Use 10 Extra Turns" adds 10 forest fights and removes 10 from storage.
- Lodge points description lists the price.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Points for 10 extra turns | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| totalexturns | How many extra turns does the player have? | 0 |

## Hooks
- `lodge` – buy link.
- `pointsdesc` – price line on the points page.
- `forest` – "Use 10 Extra Turns" link.

## Database & files
None.

## Notes
- The code actually stores the balance in an undeclared pref `extraturns`; the declared pref `totalexturns` is never used, so the user editor shows the wrong value.
- Stored turns have no daily limit, so a player can use many vials in one day.
