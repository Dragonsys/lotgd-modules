# Mass Companion Healing

`classic-lotgd/mch.php` · **Category:** Companions · **Version:** 1.0 · **Author:** Iori
**Requires:** None (uses the core mercenary camp and companions)
**Source:** mch.zip from dragonprime-reborn.ca

## Summary
Adds a "Heal all companions" option to the mercenary camp so players with several injured companions can heal them in one step.

## What it does
- On the mercenary camp main page (in every city, or only in `avail` if `all` is off) it counts injured companions that can be healed. If there are at least `req` of them, it shows "Heal all companions (X gold)".
- Cost = round(ln(level + 1) x (missing HP + 10) x 1.33). If the player cannot afford it, a greyed-out entry is shown instead.
- Choosing it heals every healable companion to full, optionally lists who was healed (`disp`), deducts the cost and returns to the camp.

## Settings
| Setting | Description | Default |
|---|---|---|
| all | Is mass healing available everywhere? | 1 |
| avail | If not, in which city is it available? | game village name |
| req | Minimum injured companions before the option shows | 2 |
| disp | Display which companions have been healed? | 1 |

## Player preferences
None declared. An undeclared pref `cost` stores the quoted price between the camp page and the heal.

## Hooks
- `header-mercenarycamp` – computes the price and adds the nav.

## Database & files
None.

## Notes
- The heal charges the price stored when the camp page was shown; it does not re-check gold at heal time.
- The unaffordable nav uses `$navtest` (typo for `$navtext`), so its label is just the price.
- Leaves `debug()` output of the cost on the camp page.
- Defines global functions `addmasshealnav()` and `massheal()`, which could clash with other modules using the same names.
