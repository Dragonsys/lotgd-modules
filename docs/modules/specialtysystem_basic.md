# Specialty System - Basic Techniques

`classic-lotgd/specialtysystem_basic.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An add-on for the Specialty Core System that gives every character the three basic academy jutsu. It cannot be chosen as a specialty; everyone gets 1 skill point in it.

## Resurrection compatibility
**Not planned for conversion.** It only gives every character the basic academy jutsu inside the Shinobi Legends specialty system, which is not planned.

## What it does
- Registers "Basic Ninjutsu" with `dragonkill_minimum_requirement` −1 (hidden from the choice list) and `basic_uses` 1 (every character gets 1 skill point in it when they pick any specialty).
- Fight skills, each costing 1 chakra, while the player has chakra available for this add-on:
  - **Kawarimi no Jutsu** – 1 round: the player neither attacks nor defends; enemy attack ×(0.5 − intelligence/100, minimum 0.1); enemy defence 0.
  - **Kakuremino no Jutsu** – 2 rounds, enemy attack ×0.8.
  - **Bunshin no Jutsu** – summons up to 5 clones (intelligence/7, rounded) as companions with 5 HP that only defend and vanish after the fight.

## Settings
None.

## Player preferences
None.

## Hooks
- `specialtysystem-register` – registers the add-on.

## Database & files
Row in the `specialtysystem` table (after a grotto Refresh). Uses `modules/specialtysystem/functions.php`. Uninstall calls `modules/specialtysystem/uninstall.php`.

## Notes
- Needs Shinobi Legends' `intelligence` account field and core companion support (`apply_companion`).
- Chakra cost comes from `cost=` in the fight nav URL (protected by forced navigation).
- Uninstall includes `specialtysystem/uninstall.php`, which redeclares `specialtysystem_uninstall()`; see the specialtysystem doc.
- Registration only takes effect after a working Refresh in the specialtysystem grotto page; see the `race_requirements` problem in the specialtysystem doc.
