# Specialty System - Genjutsu

`classic-lotgd/specialtysystem_genjutsu.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An add-on specialty ("Genjutsu", illusions) for the Shinobi Legends specialty system. Its fight skills weaken the enemy's attack and defence or make the player untouchable for a few rounds, paid from the daily chakra pool.

## Resurrection compatibility
**Not planned for conversion.** It is an add-on for `specialtysystem`, and that module is not planned.

## What it does
- Registers as **Genjutsu** (colour `` `% ``, "Prey on weak minds!") with no dragon-kill or stat requirement, so it can be picked by new characters.
- In combat it adds a "Genjutsu" block to the specialty navs. Usable chakra is the smaller of remaining chakra and the player's Genjutsu skill points.

| Jutsu | Cost | Effect |
|---|---|---|
| Narakumi no Jutsu | 1 | 5 rounds, enemy attack and defence ×0.75 |
| Kokoni Arazu no Jutsu | 3 | 5 rounds, enemy defence ×0.6 |
| Nijuu Kokoni Arazu no Jutsu | 6 | 5 rounds, enemy attack and defence ×0.5 |
| Jubaku Satsu | 10 | 3 rounds, player invulnerable |
| Suzu - Kiri | 15 | 10 rounds, enemy attack and defence ×0.25 |
| Jigoku Kouka no Jutsu | 18 | 3 rounds, enemy defence 0 |
| Kokuangyou no Jutsu | 20 | 10 rounds, enemy attack ×0.25, defence 0 |

- The cost is added to the player's spent chakra, reset on each new day.

## Settings
None.

## Player preferences
None (data is kept in the `specialtysystem` prefs).

## Hooks
- `specialtysystem-register` – adds the Genjutsu record (DK minimum 0, no stat requirements).

The core calls `specialtysystem_genjutsu_fightnav()` and `specialtysystem_genjutsu_apply()` directly.

## Database & files
Uses the core's `specialtysystem` table; uninstall removes this module's row.

## Notes
- Needs the Shinobi Legends `specialtysystem` core; after installing, a megauser must click **Refresh Specialty System Add-Ons** in the grotto to register it.
- Every skill uses the same buff key `genjutsu1`, so casting a second genjutsu replaces the first rather than stacking.
- Registration uses the misspelt key `dragonkill-active` (harmless).
- The charged cost comes from the fight link's `cost` value; the apply step does not check the chakra again and trusts the menu.
