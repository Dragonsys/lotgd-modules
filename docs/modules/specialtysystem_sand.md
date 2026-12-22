# Specialty System - Sand

`classic-lotgd/specialtysystem_sand.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An add-on specialty ("Suna Ninjutsu", sand) for the Shinobi Legends specialty system, mixing sand attacks and strong defensive buffs, paid from the daily chakra pool.

## Resurrection compatibility
**Not planned for conversion.** This sand skill tree needs `specialtysystem`, which is not planned.

## What it does
- Registers as **Suna Ninjutsu** (colour `` `6 ``, "The sand that smells of blood!"). Selectable with at least 6 dragon kills and constitution 16.
- In combat it adds a "Suna Ninjutsu (Sand)" block. Usable chakra is the smaller of remaining chakra and the player's Sand skill points. DK = dragon kills.

| Jutsu | Cost | Effect |
|---|---|---|
| Suna Shuriken | 1 | 3 area hits of 5+min(DK,25) to 10+min(DK,25) |
| Suna no Yoroi | 3 | 5 rounds, defence ×2 |
| Suna Bunshin | 5 | 10 rounds, 1 hit of 5–15 + DK per round |
| Suna no Tate | 10 | 10 rounds, attack ×0.5, defence ×3 |
| Ryuusa Bakuryuu | 15 | 5 rounds, 6 area hits of 30–60 + DK |
| Sabaku Kyuu | 18 | 5 rounds, enemy attack and defence 0 |
| Sabaku Sousou | 20 | 1 hit of 150–180 + 4×DK |

- The cost is added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None (stored in `specialtysystem` prefs).

## Hooks
- `specialtysystem-register` – adds the Sand record (DK minimum 6, constitution 16).

The core calls `specialtysystem_sand_fightnav()` and `specialtysystem_sand_apply()` directly.

## Database & files
Uses the core's `specialtysystem` table; uninstall removes this module's row.

## Notes
- Needs the Shinobi Legends `specialtysystem` core; a megauser must click **Refresh Specialty System Add-Ons** in the grotto after installing. The constitution requirement relies on Shinobi Legends' extra stats.
- Registration uses the misspelt key `dragonkill-active` (harmless).
- The charged cost comes from the fight link; the apply step makes no second chakra check; the menu is trusted.
