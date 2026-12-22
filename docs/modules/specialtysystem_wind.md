# Specialty System - Wind

`classic-lotgd/specialtysystem_wind.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An add-on specialty ("Fuuton Ninjutsu", wind) for the Shinobi Legends specialty system, adding wind attack jutsu to the fight menu paid from the daily chakra pool.

## Resurrection compatibility
**Not planned for conversion.** It requires `specialtysystem`, which is not being converted.

## What it does
- Registers as **Fuuton Ninjutsu** (colour `` `2 ``, "The cutting wind!"). Selectable with at least 12 dragon kills, intelligence 14, wisdom 12 and dexterity 15.
- In combat it adds a "Fuuton Ninjutsu (Wind)" block. Usable chakra is the smaller of remaining chakra and the player's Wind skill points. DK = dragon kills.

| Jutsu | Cost | Effect |
|---|---|---|
| Kaze no Yoroi | 1 | 5 rounds, defence ×1.05 |
| Kamaitachi no Jutsu | 3 | 3 rounds, 3 area hits of 5–15 + DK |
| Kaze Kiri | 6 | 1 hit of 15–45 + DK |
| Daikamaitachi no Jutsu | 10 | 5 rounds, 3 area hits of 15–30 + DK |
| Kaze no Yaiba | 15 | area hit of 80–120 + DK |
| Fuuton - Tatsu no Oshigoto | 18 | 5 rounds, 5 area hits of 50–90 + DK |
| Renkuudan | 20 | only if the player's mount is id 12 (Shukaku): area hit of 120–160 + 5×DK |

- The cost is added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None (stored in `specialtysystem` prefs).

## Hooks
- `specialtysystem-register` – adds the Wind record (DK minimum 12, stat requirements).

The core calls `specialtysystem_wind_fightnav()` and `specialtysystem_wind_apply()` directly.

## Database & files
Uses the core's `specialtysystem` table; uninstall removes this module's row.

## Notes
- Needs the Shinobi Legends `specialtysystem` core; a megauser must click **Refresh Specialty System Add-Ons** in the grotto after installing. The stat requirements rely on Shinobi Legends' extra stats, and Renkuudan assumes mount id 12 is Shukaku as on that server.
- The fight nav does not set a translation schema, unlike most sibling modules.
- Registration uses the misspelt key `dragonkill-active` (harmless). The charged cost comes from the fight link and is not re-checked on apply.
