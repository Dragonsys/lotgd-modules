# Specialty System - Water

`classic-lotgd/specialtysystem_water.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An add-on specialty ("Suiton Ninjutsu", water) for the Shinobi Legends specialty system, adding water jutsu to the fight menu paid from the daily chakra pool.

## Resurrection compatibility
**Not planned for conversion.** It belongs to the Shinobi Legends specialty system, which stays unconverted.

## What it does
- Registers as **Suiton Ninjutsu** (colour `` `1 ``, "The power that has no form!"). Selectable with at least 1 dragon kill and intelligence 11.
- In combat it adds a "Suiton Ninjutsu (Water)" block. Usable chakra is the smaller of remaining chakra and the player's Water skill points.

| Jutsu | Cost | Effect |
|---|---|---|
| Kirigakure no Jutsu | 1 | 5 rounds, enemy attack and defence ×0.85 |
| Kaihoudan | 3 | area hit of 15+level to 30+2×level |
| Suijinheki | 5 | 5 rounds, defence ×1.8 |
| Suiryuudan no Jutsu | 10 | 5 rounds, 3 area hits of 15–25 + level |
| Goshokuzame | 15 | 5 rounds, 5 hits of 15–25 + level |
| Daibakufu no Jutsu | 16 | 5 rounds, area hit of 40–60 + level + DK |
| Daibaku no Jutsu | 18 | 5 rounds, 5 area hits of 20–40 + level + DK |
| Daibakure no Jutsu | 20 | 5 rounds, 6 area hits of 25–40 + level + DK |

  (DK = dragon kills.) The cost is added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None (stored in `specialtysystem` prefs).

## Hooks
- `specialtysystem-register` – adds the Water record (DK minimum 1, intelligence 11).

The core calls `specialtysystem_water_fightnav()` and `specialtysystem_water_apply()` directly.

## Database & files
Uses the core's `specialtysystem` table; uninstall removes this module's row.

## Notes
- Needs the Shinobi Legends `specialtysystem` core; a megauser must click **Refresh Specialty System Add-Ons** in the grotto after installing. The intelligence requirement relies on Shinobi Legends' extra stats.
- The fight nav does not set a translation schema (other specialty modules do), so nav names are translated under the calling page's schema.
- Registration uses the misspelt key `dragonkill-active` (harmless). The charged cost comes from the fight link and is not re-checked on apply.
