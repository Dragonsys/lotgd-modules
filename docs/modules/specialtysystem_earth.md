# Specialty System - Earth

`classic-lotgd/specialtysystem_earth.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Doton (earth) ninjutsu add-on for the Specialty Core System, choosable from 3 dragon kills with strength and constitution of at least 12. Mixes area damage and strong defensive walls.

## Resurrection compatibility
**Not planned for conversion.** It needs `specialtysystem`, which is not planned, so it has nothing to attach to.

## What it does
- Registers "Doton Ninjutsu" (colour `` `q ``, "The great earth!") with minimum 3 dragon kills and stat requirements strength 12, constitution 12.
- Fight skills (chakra cost; shown when available chakra for this add-on is above cost − 1):
  - **Retsudotenshou** (1) – 4 area hits of about level/3+1 to level/3+5 (level at least 10 in the formula).
  - **Doroku Gaeshi** (3) – 5 rounds, defence ×1.5.
  - **Iwayado Kuzushi** (5) – 2 area hits of 1.5× to 3× attack.
  - **Doroudoumu** (10) – 10 rounds, enemy attack ×0.75 and 5–10 area damage per round.
  - **Doryuu Dango** (15) – one area hit around 1.5–3× dragon kills + level + 50–75.
  - **Doryuuheki** (16) – 10 rounds, defence ×2 and enemy attack ×0.5.
  - **Doryuudan** (18) – 3 area hits around 1.5–3× dragon kills + level + 55–65.

## Settings
None.

## Player preferences
None.

## Hooks
- `specialtysystem-register` – registers the add-on.

## Database & files
Row in the `specialtysystem` table (after a grotto Refresh). Uses `modules/specialtysystem/functions.php`. Uninstall calls `modules/specialtysystem/uninstall.php`.

## Notes
- For Doryuu Dango and Doryuudan the minimum damage exceeds the maximum at low dragon-kill counts (below about 17 and 7 DKs).
- Stat requirements use Shinobi Legends' `strength`/`constitution` account fields.
- Same uninstall-helper redeclare and registration caveats as `specialtysystem_basic`; see the specialtysystem doc.
