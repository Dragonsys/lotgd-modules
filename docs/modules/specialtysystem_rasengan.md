# Specialty System - Rasengan

`classic-lotgd/specialtysystem_rasengan.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A hidden add-on for the Shinobi Legends specialty system that gives the Rasengan attacks to players who learned them from `erosennin_rasengan` (training with Jiraiya). It cannot be picked as a specialty.

## Resurrection compatibility
**Not planned for conversion.** Players get these attacks from `erosennin_rasengan`, which is not planned, and the add-on sits on the unconverted specialty system as well.

## What it does
- Registered as "Rasengan" with DK minimum -1 (never on the choice page) and `noaddskillpoints`. A player gets Rasengan skill points only when `erosennin_rasengan` grants them.
- In combat, under "Extraordinary Jutsus":
  - **Rasengan** – 5 chakra (needs more than 4 left and Rasengan chakra available): one hit of 80 + 3.5×(strength+intelligence) to 100 + the same, with own attack ×0.8 that round.
  - **Ōdama Rasengan** – 11 chakra, only with more than 50 dragon kills: one hit of 120 + 5.5×(strength+intelligence) to 200 + the same, own attack ×0.7.
- The cost is added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None (stored in `specialtysystem` prefs).

## Hooks
- `specialtysystem-register` – registers the hidden Rasengan record.

The core calls `specialtysystem_rasengan_fightnav()` and `specialtysystem_rasengan_apply()` directly.

## Database & files
Uses the core's `specialtysystem` table; uninstall removes this module's row.

## Notes
- Needs the Shinobi Legends `specialtysystem` core and is meant to be used with `erosennin_rasengan` (which lists this module as a requirement and sets its skill points). Damage uses Shinobi Legends' strength and intelligence stats, which stock 1.1.x does not have. A megauser must click **Refresh Specialty System Add-Ons** after installing.
- When both skills are available the "Extraordinary Jutsus" headline is added twice.
- The charged cost comes from the fight link and is not re-checked on apply.
