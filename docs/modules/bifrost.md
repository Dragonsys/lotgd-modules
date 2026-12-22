# Bifrost Bridge

`classic-lotgd/bifrost.php` · **Category:** Valhalla · **Version:** 20070109 · **Author:** Sixf00t4, enhanced by enderwiggin and eth, Valhalla modification by Kalisiin
**Requires:** valhalla and alignment (not declared)
**Source:** ValhallaTenPack.zip from dragonprime-reborn.ca

## Summary
A way for dead players in the Valhalla afterlife to return to life: walk the Bifrost Bridge for 5 grave fights and get a random result, from instant resurrection to a fight with a monster. Several navigation links are broken.

## Resurrection compatibility
**Not planned for conversion.** Bifrost Bridge stays archived, with no conversion planned.

## What it does
- **Ancient Hall nav** ("Things to do", from the valhalla module): "Take the Bifrost Bridge".
- Intro page mentions the player's spouse (or "Mother"); choose to take the bridge.
- Taking the bridge needs 5 grave fights and costs them. Roll 1–10:
  - 1, 3, 4: turned back.
  - 2: turned back and all favor (deathpower) lost.
  - 5, 6: returned to life, +100 favor (6 also gives 1 gem).
  - 7, 8, 9: fight Fenrir-Wolf, the Frost Ogre or Grendel. Stats come from level-indexed tables; health equals the player's max HP; the fight uses soul points. Win: level-based experience, +1 turn if undamaged, +100 favor, return to life. Loss: grave fights set to 0.
  - 10: alignment above 950 (or a random 1–1000 roll without alignment) returns to life with +100 favor; otherwise refused.
- Resurrection uses `newday.php?resurrection=true`.

## Settings
None.

## Player preferences
None.

## Hooks
- `ancienthall`: nav in the Valhalla Ancient Hall.

## Database & files
Reads `accounts` for the spouse name. Includes `modules/alignment/func.php` unconditionally when the file loads, so the alignment module's files must be present.

## Notes
- Most "Return to the Ancient Halls" / "Never mind" links point to `valhalla.php&location=ancienthall`, which is not a valid URL (the valhalla module uses `runmodule.php?module=valhalla&location=ancienthall`). Only case 3 uses the working link.
- `$lover` is only set on the intro page, so it is empty in the result texts.
- `if ($gems = 2)` is an assignment, so case 6 always gives 1 gem.
- The monster stat tables have 15 entries indexed from 0, so a level-15 player reads past the end (empty attack/defence).
