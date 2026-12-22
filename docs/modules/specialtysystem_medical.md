# Specialty System - Medical

`classic-lotgd/specialtysystem_medical.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An add-on specialty ("Medical Ninjutsu") for the Shinobi Legends specialty system. Its fight skills are mostly healing and enemy-weakening effects, paid from the daily chakra pool.

## Resurrection compatibility
**Not planned for conversion.** It is an add-on for `specialtysystem`, the Shinobi Legends framework that is not being converted.

## What it does
- Registers as **Medical Ninjutsu** (colour `` `! ``, "The power to give life!"). Selectable with at least 4 dragon kills, intelligence 14 and wisdom 12.
- In combat it adds a "Medical Ninjutsu" block. Usable chakra is the smaller of remaining chakra and the player's Medical skill points.

| Jutsu | Cost | Effect |
|---|---|---|
| Chikatsu Saisei no Jutsu | 1 | 5 rounds, regen level+1 |
| Dokugiri | 2 | 5 rounds, area hit of 5+min(50,3×DK) to 10+min(100,3×DK) |
| Chakra Kyuuin no Jutsu | 5 | 5 rounds, regen 2×level, enemy attack ×0.6 |
| Ranshinshou | 8 | 10 rounds, enemy attack and defence ×0.6 |
| In'yu Shoumetsu | 15 | 12 rounds, regen 10% of max HP |
| Shousen Jutsu: attack muscles | 16 | 10 rounds, enemy attack ×0.25 |
| Shousen Jutsu: attack organs | 18 | 10 rounds, enemy defence ×0.25 |
| Souzou Saisei | 20 | heals to full HP, then 10 rounds defence ×3 |

  (DK = dragon kills.) The cost is added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None (stored in `specialtysystem` prefs).

## Hooks
- `specialtysystem-register` – adds the Medical record (DK minimum 4, stat requirements).

The core calls `specialtysystem_medical_fightnav()` and `specialtysystem_medical_apply()` directly.

## Database & files
Uses the core's `specialtysystem` table; uninstall removes this module's row.

## Notes
- Needs the Shinobi Legends `specialtysystem` core; a megauser must click **Refresh Specialty System Add-Ons** in the grotto after installing. The intelligence/wisdom requirements rely on Shinobi Legends' extra character stats.
- Registration uses the misspelt key `dragonkill-active` (harmless).
- The charged cost comes from the fight link; the apply step does not recheck the chakra and takes the menu's word for it.
