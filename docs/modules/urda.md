# Spring of Urda

`classic-lotgd/urda.php` · **Category:** Valhalla Specials · **Version:** 1.0 · **Author:** Zachery Delafosse (Oasis), Valhalla modification by Kalisiin
**Requires:** None declared (needs valhalla)
**Source:** ValhallaTenPack.zip from dragonprime-reborn.ca

## Summary
A random event in the Valhalla module's Ancient Hall (the afterlife for good-aligned players). A sprite offers gold, gems or wisdom; asking for riches is punished, asking for wisdom is rewarded, often including a free resurrection.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this Valhalla sprite event.

## What it does
- Event in the `ancienthall` location (chance 60), shown while a dead player searches the Ancient Hall.
- The player may approach the spring or leave.
- **Ask for gold** or **Ask for gems**: the sprite is angry; soul points and grave fights are set to 0.
- **Ask for wisdom**: one of three rewards is withheld at random (1 in 4 chance that all three are given):
  - 2-4 gems,
  - 300-1500 gold,
  - "A new life": a **Continue** link to `newday.php`, which gives the player a new day and brings them back to life.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `ancienthall` (chance 60).

## Database & files
None.

## Notes
- Links go to `runmodule.php?module=valhalla&location=ancienthall&op=...`, so it only works with the valhalla module, which dispatches Ancient Hall events.
- The "new life" link is a plain `newday.php`, not a resurrection, so it grants a full new day (turns, spirits, buffs) as well; that is very generous for a 60-weight event.
- The header comment still says it is a forest event; it is not.
