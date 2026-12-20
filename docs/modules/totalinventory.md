# Total Inventory Module

`classic-lotgd/totalinventory.php` · **Category:** General · **Version:** 1.00 · **Author:** BWatford
**Requires:** None
**Source:** totalinventory00.zip from dragonprime-reborn.ca

## Summary
Adds a "View Contents" link to the character stats that opens a popup showing everything the player carries, gathered from the core and many popular add-on modules. It also hides those modules' own separate stat blocks.

## Resurrection compatibility
**Not planned for conversion.** Only matters with the Inventory system (`inventory`), which is not converted.

## What it does
- In the stats panel adds an "Equipment Info" section with a **View Contents** popup link.
- While the stats are drawn it blocks the `charstats` output of `trading`, `clinic`, `lumberyard`, `quarry`, `metalmine`, `oceanquest` and `runes`, then unblocks them, so their separate stat entries disappear.
- The popup is a six-box table with wood/parchment backgrounds:
  - **Backpack**: village trader goods (`trading`), mining tools (`metalmine`), Ocean Quest items, rations (`usechow`).
  - **Pouch**: gold and gems, gold in bank, banked gems (`bankmod`), healing herbs (`clinic`), Ocean Quest decrees/passes/jewelry, runes (`runes`).
  - **Equipped Items**: weapon and armor.
  - **Sack**: lumber, stone and metal (`lumberyard`, `quarry`, `metalmine`), trading goods, bear souvenirs (`bearhof`).
  - **Magic Items**: Ocean Quest scrolls and potions from CortalUX's potion modules (`dartpotion`, `deathdoorpotion`, `potions`, `marriagepotion`, `movepotion`, `notionpotion`, `rechargepotion`, `reversepotion`).
  - **Mounts, Pets & Companions**: core mount, `metalmine` canary.
- Each section only shows for modules that are installed and items the player has. It is display-only; nothing is changed.

## Settings
None.

## Player preferences
None.

## Hooks
- `charstats` (priority 1, `totalinventory_dohook1`) – blocks the supported modules and adds the link.
- `charstats` (priority INT_MAX, `totalinventory_dohook2`) – unblocks them.
- Provides display hooks for other modules: `ti_backpack`, `ti_pouch`, `ti_equipped`, `ti_sack`, `ti_magic`, `ti_mounts` and per-category hooks such as `ti_backpack_misc`, `ti_pouch_currency`, `ti_magic_potions`, `ti_mounts_pets`, plus `ti_*_cust` for custom categories (see the bundled `Tutorial.pdf`).

## Database & files
- No tables. Reads other modules' prefs/settings (`allprefs` arrays of trading, metalmine, oceanquest, lumberyard, quarry; clinic `amount1`–`amount16`; runes; bankmod; potion modules; usechow; bearhof).
- Section code in `modules/totalinventory/` (`backpack.php`, `pouch.php`, `equipped.php`, `sack.php`, `magic.php`, `mounts.php`); images `t0006.gif` and `wood.jpg`; `readme.txt` and `Tutorial.pdf` (module-writer guide).

## Notes
- Sets `override_forced_nav`, so the popup can be opened at any time; it only reads the current player's own data.
- The category flags are local variables inside the run function, so another module's hook cannot switch a category on. Module-supplied sub-hooks only appear when a built-in item already enabled that category; "Misc"/"Worn" equipped and "Companions" never show.
- Typo in `pouch.php`: having gems sets `$ti_pouchchat_currency` instead of `$ti_pouchcat_currency`, so gems alone (no gold) do not show the Currency heading.
- Blocking the listed modules' `charstats` hides their stats even if the player never opens the popup.
