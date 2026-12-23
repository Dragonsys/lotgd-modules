# Alignment Events

`classic-lotgd/alignmentevents.php` · **Category:** Forest Specials · **Version:** 3.12 · **Author:** CortalUX, modified by DaveS and Selenity Hyperion
**Requires:** alignment 1.8
**Source:** alignmentevents.zip from dragonprime-reborn.ca

## Summary
A once-a-day forest event that presents one of 12 small moral choices (spiders, a sinking boat, a lion with a thorn, Red Riding Hood, Hansel and Gretel…). Helping raises alignment and hindering lowers it.

## Resurrection compatibility
**Not planned for conversion.** Twelve small moral choices in the forest that nudge alignment add little, so this one stays out.

## What it does
- Forest event with chance 100 until the player has seen it that day.
- One of 12 scenes is chosen at random. Options are Help, Hinder and Ignore.
  - **Help:** alignment +`aligngood` (default 1), plus a news line.
  - **Hinder:** alignment −`alignbad` (default 1), plus a news line.
  - **Ignore:** no change, plus a news line.
- There are no other rewards or costs.

## Settings
| Setting | Description | Default |
|---|---|---|
| alignbad | Alignment lost for being evil | 1 |
| aligngood | Alignment gained for being good | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| aligntried | Had the event this new day | 0 |

## Hooks
- `newday`: resets `aligntried`.
- Event hook `forest`: chance 100 or 0 via `alignmentevents_chance()`.

## Database & files
None.

## Notes
- Changes alignment with `increment_module_pref` directly, which skips Alignment Core's `align-val-adjust` hook.
- With chance 100 it fires very often until seen each day.
- The scene 10 "hinder" news text wrongly ends "How kind!!!".
