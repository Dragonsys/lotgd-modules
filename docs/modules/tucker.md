# The Tucker Prince

`classic-lotgd/tucker.php` · **Category:** Village · **Version:** 1.1 · **Author:** Shannon Brown, based on code by Markus Wienhoefer
**Requires:** None

## Summary
A holiday-themed village version of the RSP gnome: play "candy cane, latke, rasgulla" (rock-paper-scissors) against a dwarf prince for a gem and a small attack buff.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- Adds "Tucker Prince" to the tavern nav section of the village set in `tuckerloc`.
- The player can talk to him and play. A match is first to 2 points; the prince picks at random each round (fair odds), ties score nothing.
- **Win**: +1 gem and "Tucker Triumph!" buff (attack x1.05; 30 rounds at 10 or fewer DKs, 20 rounds above). Sets `playedtoday`, so no more games today.
- **Lose**: HP reduced to 80% of current, but a "Tucker Feast" buff (attack x1.02; 15 rounds at 10 or fewer DKs, 10 above). `playedtoday` is not set, so the player may try again.
- `playedtoday` resets at new day; `tuckerloc` follows a capital rename.

## Settings
| Setting | Description | Default |
|---|---|---|
| tuckerloc | Where does the stand appear | the capital (`villagename`) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| playedtoday | Has the player won today? | No |
| playerpoints | Player points in the current game | 0 |
| princepoints | Prince points in the current game | 0 |

## Hooks
- `village`: adds the nav link in the chosen village.
- `newday`: resets `playedtoday`.
- `changesetting`: keeps `tuckerloc` in step with a renamed capital.

## Database & files
None.

## Notes
- Because a loss does not end play for the day, players can keep playing until they win their one gem.
- Several flavor texts and comments do not match the actual win table (e.g. the comment "candy beats rasgulla" sits on a branch where the prince wins).
