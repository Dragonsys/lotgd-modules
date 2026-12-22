# The Sunny Spot: Drinks

`improbable-island/modules/pub_kittania_drinks.php` · **Category:** Pubs · **Version:** 2010-09-24 · **Author:** Dan Hall / Emily Hall
**Requires:** pub_kittania
**Source:** lotgd-archivist/Improbable-Island

## Summary
The drinks menu for The Sunny Spot pub in Kittania. It adds two drinks that give short combat buffs, with different effects for KittyMorph players. Robots are refused service.

## What it does
- Robot players (race `Robot`) get an apologetic greeting and no drinks.
- **Vegetable Cider** – 25 Requisition (gold). Buff "Warm Cider Fuzzies": defence ×1.1 for 15 rounds. KittyMorphs get extra flavour text (a mouse in the cider).
- **Tigger Balm** – 40 gold.
  - Non-KittyMorphs: "Tigger Balm Shakes", attack ×1.4 and defence ×0.8 for 25 rounds.
  - KittyMorphs: "Tigger Balm Warmth", attack ×1.2 and defence ×1.1 for 25 rounds.
- No limit on how many drinks per day; buying again just re-applies the buff.

## Settings
None.

## Player preferences
None.

## Hooks
- `pub_kittania_bartender` – supplies the drink list (or the Robot refusal text).
- `pub_kittania_drink` – charges gold and applies the buff.

## Database & files
None.

## Notes
- Gold is taken without checking the balance again. The bar menu only shows affordable drinks as active links, and forced navigation keeps players from going around it.
- Commented-out code shows the drinks once added stamina through Improbable Island's staminasystem; as written the module only needs stock buff functions plus `pub_kittania`.
- Race names (`Robot`, `KittyMorph`) are Improbable Island races.
