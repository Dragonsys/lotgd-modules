# Beggars Lane

`classic-lotgd/beggarslane.php` · **Category:** Village · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (uses alignment if active)
**Source:** beggarslane.zip from dragonprime-reborn.ca

## Summary
A village chat area where players can beg, and other players can give alms. The alms go to the most recent poster in the lane.

## What it does
- **Village nav** (tavern section): "Beggars Lane", in every village. Shows a commentary area ("beggarslane" section).
- **Give alms**: offered if the player has gold and has given fewer than `daily` times today. The amount is round(level/3 × ln(gold) + 20), or half the player's gold if that is smaller (gold counted up to 10,000).
- The gold goes to the author of the latest comment in the lane, provided that player has received fewer than 2 × `daily` alms today. The receiver gets a system mail; the giver has a 1-in-10 chance of +1 charm and, with alignment, a 1-in-20 chance of +1 alignment.
- Giving to yourself is refused.
- Counters reset at new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| daily | Times a player can give per day (receivers get at most twice this) | 1 |

## Player preferences
Declared under the wrong key (`preferences` instead of `prefs`), so they do not appear in the editor, but the code still uses them:
| Preference | Description | Default |
|---|---|---|
| receive | Times received alms today | |
| gave | Times gave alms today | |

## Hooks
- `village` (priority 50): nav.
- `newday` (priority 50): resets counters.

## Database & files
Reads `commentary` and `module_userprefs`; updates the receiver's gold directly in `accounts`.

## Notes
- The recipient query joins on the `receive` pref with a WHERE clause, so a player who has never had that pref written cannot be chosen.
- The recipient is whoever posted last, even if that was long ago.
- Reads an unused `cost` setting.
