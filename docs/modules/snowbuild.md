# Snowman Building Contest

`classic-lotgd/snowbuild.php` · **Category:** Village · **Version:** 1.0 · **Author:** Red Yates & Shannon Brown
**Requires:** None

## Summary
A winter village minigame: pay gold to build a snowman and possibly win prize money; the latest first-prize winner is named in the village description. A reskin of the pumpkin-carving contest.

## Resurrection compatibility
**Not planned for conversion.** The snowman contest is a winter reskin of the pumpkin-carving one, and I decided not to offer seasonal modules on Resurrection Enhanced.

## What it does
- Adds "Snowman Building" to the market nav section in the village set by `snowbuildloc`.
- The player may build `perday` times per day, paying `cost` gold each time (needs the gold on hand).
- Result roll 1-30:
  - 30 (1 in 30): First Prize, wins 5x cost, becomes the displayed `winner`, buff "First Prize" (10 rounds, atk/def x1.02).
  - 21-29 (9 in 30): wins 3x cost.
  - 11-20 (10 in 30): wins back the cost.
  - 1-10 (10 in 30): nothing.
- In the contest village, the village description shows a snowman with the winner's name.
- `tries` resets at new day; `snowbuildloc` follows a renamed capital.

## Settings
| Setting | Description | Default |
|---|---|---|
| perday | Tries at building per day | 1 |
| cost | How much to carve a snowman | 25 |
| snowbuildloc | Village the snowman building is in | (empty) |
| winner | Whose snowman is on display (acctid) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tries | Times built today | 0 |

## Hooks
- `village`: adds the nav link in the chosen village.
- `village-desc`: shows the winner's snowman.
- `newday`: resets `tries`.
- `changesetting`: follows a capital rename.

## Database & files
None. Reads `accounts.name` for the winner.

## Notes
- `snowbuildloc` defaults to empty, so the contest does not appear anywhere until an admin picks a village.
- The winner's name is read with `db_query_cached` under key `snowmanwinner`, and the cache is not invalidated when a new winner is set, so the old name can show until the cache expires.
- Expected return is above cost (5/30 + 27/30 + 10/30 = 1.4x per try).
