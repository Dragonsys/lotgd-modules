# Core Names: 2 Cities

`classic-lotgd/namemod.php` · **Category:** Administrative · **Version:** 1.01 · **Author:** DaveS
**Requires:** cities 1.0
**Source:** namemod0.zip from dragonprime-reborn.ca

## Summary
Lets the admin rename the village links for core buildings (forest, mercenary camp, lodge, weapons, armor, bank, gypsy, gardens, rock, clan halls) in up to two chosen cities.

## Resurrection compatibility
**Not planned for conversion.** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it.

## What it does
- For each of two cities (`loc1`, `loc2`), every building with its `...mod` flag set has its normal village nav blocked and replaced by a link with the custom name from `...new`.
- In the capital city the forest entry is skipped.
- Section placement: forest and mercenary camp under the gate nav; lodge under the fight nav; weapons, armor, bank, gypsy under the market nav; gardens, rock, clan under the tavern nav.

## Settings
Per city N = 1 and 2:

| Setting | Description | Default |
|---|---|---|
| locN | Location of these programs | game's village name |
| forestmodN / forestnewN | Rename the forest / new name | 0 / 0 |
| mercenarycampmodN / mercenarycampnewN | Rename the mercenary camp / new name | 0 / (empty) |
| lodgemodN / lodgenewN | Rename the lodge / new name | 0 / (empty) |
| weaponmodN / weaponnewN | Rename the weapons store / new name | 0 / (empty) |
| armormodN / armornewN | Rename the armor store / new name | 0 / (empty) |
| bankmodN / banknewN | Rename the bank / new name | 0 / (empty) |
| gypsymodN / gypsynewN | Rename the gypsy hut / new name | 0 / (empty) |
| gardensmodN / gardensnewN | Rename the gardens / new name | 0 / (empty) |
| rockmodN / rocknewN | Rename the curious rock / new name | 0 / (empty) |
| clanmodN / clannewN | Rename the clan halls / new name | 0 / (empty) |

## Player preferences
None.

## Hooks
- `village`: block and replace navs.

## Database & files
None.

## Notes
- `forestnew1`/`forestnew2` are declared `bool` instead of `text`, so the forest's new name cannot be entered properly.
- The weapons store is built as `weapon.php`, but the core file is `weapons.php`: the original link is not blocked and the new link leads to a missing page.
- New links are `<file>.php?.N` (a dummy query string to keep them unique).
