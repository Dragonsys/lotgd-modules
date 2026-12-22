# Ghost Town Villager's Hut

`classic-lotgd/ghosthut.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None (designed to sit in the Ghost Town village from `ghosttown`)

## Summary
A Halloween "trick or treat" hut in a village. Players take bags of sweets: modest amounts heal a little, greed is punished.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
Adds "Villager's Hut" to the tavern section of the village nav in the configured village. The player chooses to eat 1–4 bags:
- **1 bag:** HP becomes the larger of +3 or +2%. Can return for more.
- **2 bags:** HP becomes the larger of +5 or +3%. Can return for more.
- **3 bags:** caught by "SaucyWench" with a bucket of water; HP reduced to 85% (min 1).
- **4 bags:** you flee through thorns; HP reduced to 65% (min 1) and lose 1 charm (if above 0).
- When eating 1 or 2 bags there is a 1-in-8 chance of also gaining 2 forest turns.
- Once 3 or more bags have been eaten today the hut refuses you. Count resets on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| ghosthutloc | Where the hut appears | main village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| eattoday | How much the user has eaten today | 0 |

## Hooks
- `changesetting` — follows a village rename.
- `newday` — resets `eattoday`.
- `village` — adds the nav in the configured village.

## Database & files
None.

## Notes
- The daily limit is only checked on the entry page. In normal play a player who has eaten 2 bags gets "Return for More", which offers all four options again, so they can eat up to 6 bags in a day (2 + 4) before being refused.
- HP can be raised above max HP by the healing options.
