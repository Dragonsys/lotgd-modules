# Sichae's Apple Shop

`classic-lotgd/sichshop.php` · **Category:** Village · **Version:** 2.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** sichshop.zip from dragonprime-reborn.ca

## Summary
A village shop selling magic apples for a small, level-based gold price. Every apple gives a random bonus, so it is a cheap daily buff source; check the balance before enabling.

## Resurrection compatibility
**Not planned for conversion.** Sichae's apple shop stays in the archive.

## What it does
- Village market nav **Sichae's Apple Shop** in `shoploc`, for players with at least `mindk` dragon kills.
- **Peruse the Selection** offers six apple colours (green, red, blue, brown, white, black). Each costs level x `mult` gold (default 20 x level). The colour only changes the flavour text; the effect is the same random roll for all:
  1. +1 max HP
  2. +1-500 gold
  3. +1-4 charm
  4. +1-3 gems
  5. + `expgain` x current experience (default 10%)
  6. +1-3 forest turns
- Up to `eatsallowed` apples per day (default 3), reset at new day.
- **Listen to Sichae**: a long backstory text mentioning `village`.

## Settings
| Setting | Description | Default |
|---|---|---|
| village | Village name used in Sichae's story | Degolburg |
| mult | Level multiplier for the price | 20 |
| eatsallowed | Apples allowed per day | 3 |
| expgain | Experience multiplier (0-1) | 0.1 |
| mindk | Minimum DK before the shop appears | 0 |
| shoploc | Where the shop appears | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| eatentoday | Apples eaten today | 0 |

## Hooks
- `changesetting`: follows a village rename.
- `newday`: resets `eatentoday`.
- `village`: shop link.

## Database & files
None.

## Notes
- Every outcome is a gain; at 20 gold per level the gold result alone (average 250) usually exceeds the price, and the max HP and gem results are permanent. Consider raising `mult` or lowering `eatsallowed`.
- The run function does not check the shop location or `mindk`; it counts on the village link being the only way in.
