# Drunkard

`classic-lotgd/drunkard.php` · **Category:** Inn Specials · **Version:** 1.0 · **Author:** JT Traub, with mods suggested by Jason Still
**Requires:** None

## Summary
Small inn event: a drunk patron bumps into the player, who either gets ale spilled on them (lose 1 charm) or helps him to a chair (gain 1 charm).

## What it does
- Random inn event, chance 100 until the player has seen it `maxseen` times today, then 0.
- Roll 1-100; below `spillchance` the ale spills: -1 charm (not below 0), and your partner laughs. Otherwise +1 charm.
- Seen count resets each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| spillchance | Chance that the drunk spills beer on you (0-100) | 30 |
| maxseen | How many times per day (0 unlimited) | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seen | How many times has the drunkard been seen today? | 0 |

## Hooks
- `inn` (event hook) — chance from `drunkard_chance()`.
- `newday` — resets `seen`.

## Database & files
None.

## Notes
- `maxseen` 0 does not mean unlimited as the label says: the check is `seen < maxseen`, so 0 disables the event.
- The spill test is `roll < spillchance`, so the real chance is one point lower than the setting.
