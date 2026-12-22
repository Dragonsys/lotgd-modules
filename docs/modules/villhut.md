# Villager's Hut

`classic-lotgd/villhut.php` · **Category:** Village · **Version:** 1.1 · **Author:** Shannon Brown
**Requires:** None

## Summary
A small seasonal village stop (trick-or-treat style): take bags of sweets from an unattended porch for a little healing, but greed is punished. Up to 3 bags per day.

## Resurrection compatibility
**Not planned for conversion.** It is a seasonal trick-or-treat stop, and I'm not offering seasonal modules on Resurrection Enhanced.

## What it does
- Adds "Villager's Hut" to the tavern nav section of the village set in `villhutloc`.
- Choices on the porch:
  - **Eat 1**: HP + max(3, 2%); **Eat 2**: HP + max(5, 3%). Either has a 1 in 8 chance of +2 forest fights. "Return for More" appears while under 3 bags today.
  - **Eat 3**: soaked with a bucket of water, HP x0.85 (min 1).
  - **Eat 4**: flee through thorns, HP x0.65 (min 1), -1 charm.
- Once 3 or more bags have been taken today, the hut refuses.
- `eattoday` resets at new day; `villhutloc` follows a capital rename.

## Settings
| Setting | Description | Default |
|---|---|---|
| villhutloc | Where does the hut appear | the capital (`villagename`) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| eattoday | How much the user has eaten today | 0 |

## Hooks
- `village`: adds the nav link in the chosen village.
- `newday`: resets `eattoday`.
- `changesetting`: keeps `villhutloc` in step with a renamed capital.

## Database & files
None.

## Notes
- Healing is not capped at max HP.
- The bucket text names "SaucyWench" (the author) as the person throwing the water.
