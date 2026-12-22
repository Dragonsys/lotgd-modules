# Specialty System - Air

`classic-lotgd/specialtysystem_air.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver
**Requires:** specialtysystem 1.0
**Source:** lotgd-archivist/lotgd_avanae (modules)

## Summary
An add-on skill tree ("Fuuton Ninjutsu", air jutsu) for Oliver Brendel's Specialty System, from a Naruto-themed server. It registers seven air attacks that draw on the system's shared skill points (chakra).

## Resurrection compatibility
**Not planned for conversion.** It is an add-on for the Shinobi Legends specialty system, which is not planned.

## What it does
- Registers with `specialtysystem` as "Fuuton Ninjutsu" ("The cutting air!"), available from 12 dragon kills and only to players with intelligence 14, wisdom 12 and dexterity 15.
- **Combat skills** (shown when enough uses are available; cost in uses):
  - Kaze no Yoroi (1): defence ×1.05 for 5 rounds.
  - Kamaitachi no Jutsu (3): area attack, 3 hits of 5–15 + DK damage for 3 rounds.
  - Kaze Kiri (6): one hit of 15–45 + DK.
  - Daikamaitachi no Jutsu (10): area attack, 3 hits of 15–30 + DK for 5 rounds.
  - Kaze no Yaiba (15): one hit of 80–120 + DK.
  - Fuuton - Tatsu no Oshigoto (18): area attack, 5 hits of 50–90 + DK for 5 rounds.
  - Renkuudan (20): only with mount id 12 (Shukaku); one hit of 120–160 + 5 × DK.
- Using a skill adds its cost (from the nav's `cost` parameter) to the system's used points.

## Settings
None.

## Player preferences
None (uses are tracked by `specialtysystem`).

## Hooks
- `specialtysystem-register` – registers the skill tree.

Called by `specialtysystem` through `specialtysystem_air_fightnav()` and `specialtysystem_air_apply()`.

## Database & files
No tables of its own; registration goes into `specialtysystem`'s table. Uses `modules/specialtysystem/functions.php` and `uninstall.php` (from the `specialtysystem` module already in this repo; all functions it calls exist there).

## Notes
- The stat requirements use `intelligence`, `wisdom` and `dexterity` account fields, which stock 1.1.x does not have; on a stock server the requirement check reads empty values and the specialty is never available.
- It registers `"dragonkill-active"` with a hyphen while the system reads `dragonkill_active`, so that value is stored empty.
- Uninstall includes `modules/specialtysystem/uninstall.php`, which declares `specialtysystem_uninstall($modulename)`. The main `specialtysystem.php` declares a function with the same name, so uninstalling this module on a request where `specialtysystem.php` is already loaded fatals with "cannot redeclare".
- Renkuudan depends on a mount with id 12 being the Shukaku mount on that server.
- Uses `declare(strict_types=1)` and return types (PHP 7+).
