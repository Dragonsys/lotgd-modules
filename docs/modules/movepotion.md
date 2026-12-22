# Motion Potions

`classic-lotgd/movepotion.php` · **Category:** Potions · **Version:** 2.4 · **Author:** CortalUX
**Requires:** potionshop (for the shop listing; not declared); optional: worldmap/worldmapen, backpack, newbieisland
**Source:** movepotion.zip from dragonprime-reborn.ca

## Summary
Sells single-use "Motion Potions", each tied to a destination city; drinking one teleports the player there instantly from a village, skipping normal travel.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the Motion Potions.

## What it does
- **Buying**: listed in the potion shop (potionshop module) as "Motion Potions" for `pCost` gold (default 1000). The player picks a destination from all valid cities (excluding Newbie Island and any in `notAllowed`). Free potions (`freepot`) are used first if the player has any.
- **Using**: potions appear in the stats bar as clickable icons under "Click and use Items". On village (and grotto) pages, clicking a potion for another city moves the player there and offers "Step into the Whirlwind" to the village. Elsewhere the icons are greyed out. On the world map (worldmap/worldmapen) a list of potion links is shown too, if `allowMap`.
- If the destination is no longer a valid location, the potion is consumed, a demon (`invDemon`) appears, the player stays put and gets one free potion.
- The backpack module's view lists the player's potions and free potions.
- Admins with Edit Users get a potion for every city, refreshed on every stats render, if `adminPotion`.
- **Install**: copy `modules/movepotion/images/movepotion/` (potion.gif, potionclear.gif) to the game's `images/movepotion/`. Install deletes an old `images/movepotion/potionclear.png` if present.

## Settings
| Setting | Description | Default |
|---|---|---|
| movebuy | Allow users to buy motion potions | 1 |
| pCost | Cost of potions (gold) | 1000 |
| invDemon | Name of the invalid-location demon | Xaxziban |
| adminPotion | Admins (Edit Users) have all potions | 1 |
| allowMap | Allow use from the world map | 1 |
| notAllowed | Comma-separated towns users cannot buy potions for | -=NONE=- |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| potions | Owned potions (destinations joined by `\|@^@\|`) | (blank) |
| freepot | Free motion potions owed | 0 |

## Hooks
- `potionshop-list` – adds the potion to the potion shop.
- `backpack` – lists potions in the backpack.
- `header-runmodule` – potion links on the world map pages.
- `charstats` – potion icons; refreshes admin potions.

## Database & files
No tables. Images in `modules/movepotion/images/movepotion/`; readme in `modules/movepotion/readme.txt`.

## Notes
- The module sets `allowanonymous` to true, which lets logged-out visitors call its pages; there is no reason for this and it should be turned off.
- Using a potion does not check that the player is actually in a village (only the stats icons are disabled elsewhere); the world-map links let players teleport out of the middle of a map journey.
- `notAllowed` is only applied when buying; existing potions for a later-banned town still work.
- The current-location potion is still a clickable link and consumes the potion with no effect.
- The tooltips call `ddrivetip()`/`hideddrivetip()`, which this module no longer ships (removed in 1.8); without another module providing them the hover causes JavaScript errors.
