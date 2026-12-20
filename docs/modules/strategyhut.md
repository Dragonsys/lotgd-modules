# The Strategy Hut

`classic-lotgd/strategyhut.php` · **Category:** Village · **Version:** 1.0.2 · **Author:** Atrus
**Requires:** None

## Summary
A newbie help shop: for a few gold, Atrus gives a random gameplay tip. Only shown to players with no dragon kills (and to superusers).

## What it does
- Adds "The Strategy Hut" to the market nav of the village set in `hutloc`, only for players with 0 dragon kills or any superuser flag.
- "Ask for Advice" costs `cost` gold and shows one of 21 random tips (healing, banking, PvP caution, favor, petitions, feeding mounts, etc.). `{deathoverlord}` in tips is replaced with the server's death overlord name.
- Not enough gold: no tip.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | How much gold does a visit cost per level | 5 |
| hutloc | Where does it appear | the capital (`villagename`) |

## Player preferences
None.

## Hooks
- `village`: adds the nav link in `hutloc` for eligible players.
- `changesetting`: keeps `hutloc` in step with a renamed capital.

## Database & files
None.

## Notes
- Despite the setting text "per level", the code charges a flat `cost`, not `cost * level`.
- One tip tells players to log in only once per game day "or you will be killed repeatedly"; edit the phrase list if that does not fit your server.
