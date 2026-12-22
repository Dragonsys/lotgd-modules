# Notion Potions

`classic-lotgd/notionpotion.php` · **Category:** Potions · **Version:** 1.0 · **Author:** CortalUX
**Requires:** potionshop 1.0
**Source:** notionpotion.zip from dragonprime-reborn.ca

## Summary
A potion sold in CortalUX's Potion Shop that lets a player spy on another player's stats (level, HP, gold, weapon, location, attack, defense, etc.), as an alternative to the Dark Horse Tavern.

## Resurrection compatibility
**Not planned for conversion.** I'm not bringing this spying potion over to Resurrection Enhanced.

## What it does
- Listed in the Potion Shop (`potionshop-list`) for `pCost` gold when `notbuy` is on. Buying adds one to the player's stock.
- Owned potions appear as clickable potion icons in a "Click and use Items" stat section, usable only on village, forest or Grotto pages.
- Drinking: a fey (`fName`) appears; the player searches by name (fuzzy match), clicks a result, and sees that player's name, level, max HP, gold, "gems", weapon, location, alive/logged-in status, attack, defense, DKs and sex, plus a mail link. Only then is the potion used up.
- Staff with SU_EDIT_USERS get an endless supply if `adminPotion` is on.
- Shows the count in the backpack (if the potionshop's `check_show` pref is set).

## Settings
| Setting | Description | Default |
|---|---|---|
| notbuy | Allow users to buy notion potions? | 1 |
| pCost | Cost of notion potions | 500 |
| adminPotion | Admins (edit users) have unlimited potions? | 1 |
| fName | Name of the fey | Xessa |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| notPot | Notion potions owned | 0 |

## Hooks
- `backpack`: shows the count.
- `charstats`: potion icons / use links.
- `potionshop-list`: shop entry.

## Database & files
Reads `accounts`. Images expected at `images/notionpotion/potion.gif` and `potionclear.gif`; they ship with the potionshop pack (`modules/potionshop/potionpack/images/notionpotion/`) and must be copied to the game's `images/` folder.

## Notes
- The name search puts the POSTed text into `LIKE` without escaping (each character is followed by `%`, which makes injection awkward but a quote still breaks the query).
- The "Gems" line prints the target's gold.
- Tooltips call `ddrivetip()`, a JavaScript function that must exist in the skin.
- Install/uninstall print status messages.
