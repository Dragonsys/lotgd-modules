# Specialty System - Ice

`classic-lotgd/specialtysystem_ice.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An add-on specialty ("Hyouton Ninjutsu", ice) for the Shinobi Legends specialty system, adding ice attack jutsu to the fight menu paid from the daily chakra pool.

## Resurrection compatibility
**Not planned for conversion.** It requires `specialtysystem`, which is not planned.

## What it does
- Registers as **Hyouton Ninjutsu** (colour `` `l ``, "The cold and merciless technique!"). Selectable with at least 8 dragon kills, intelligence 12, strength 12 and constitution 16.
- In combat it adds a "Hyouton Ninjutsu (Ice)" block. Usable chakra is the smaller of remaining chakra and the player's Ice skill points.

| Jutsu | Cost | Effect |
|---|---|---|
| Hyourou no Jutsu | 1 | enemy cannot attack for 1 round |
| Tsubame Fubuki | 3 | 5 rounds, 3+level/5 hits of 5+min(35,DK) to 15+min(75,DK) |
| Haryuu Mouko | 6 | 5 rounds, 1 hit of 15+min(35,DK) to 30+min(75,DK) |
| Ikkaku Hakugei | 8 | 1 round, area hit for 30–90 + DK |
| Rouga Nadare no Jutsu | 12 | 5 rounds, 4 area hits of 15–50 + DK |
| Kokuryuu Boufuusetsu | 16 | 1 round, 3 hits of 60–100 + DK |
| Souryuu Boufuusetsu | 20 | 3 rounds, 6 hits of 30–80 + DK |

  (DK = dragon kills.) The cost is added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None (stored in `specialtysystem` prefs).

## Hooks
- `specialtysystem-register` – adds the Ice record (DK minimum 8, stat requirements).

The core calls `specialtysystem_ice_fightnav()` and `specialtysystem_ice_apply()` directly.

## Database & files
Uses the core's `specialtysystem` table; uninstall removes this module's row.

## Notes
- Needs the Shinobi Legends `specialtysystem` core; a megauser must click **Refresh Specialty System Add-Ons** in the grotto after installing.
- The repo also has `specialtysystem_kekkei_genkai_hyouton`, a separate ice bloodline specialty.
- Registration uses the misspelt key `dragonkill-active` (harmless).
- The charged cost comes from the fight link; the apply step never checks the chakra again, so it trusts what the menu showed.
