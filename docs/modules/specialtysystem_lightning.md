# Specialty System - Lightning

`classic-lotgd/specialtysystem_lightning.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An add-on specialty ("Rai Ninjutsu", lightning) for the Shinobi Legends specialty system, adding lightning jutsu to the fight menu paid from the daily chakra pool.

## Resurrection compatibility
**Not planned for conversion.** It adds skills to `specialtysystem`, which is not planned.

## What it does
- Registers as **Rai Ninjutsu** (colour `` `t ``, "The shocking technique!"). Selectable with at least 9 dragon kills; no stat requirements.
- In combat it adds a "Rai Ninjutsu (Lightning)" block. Usable chakra is the smaller of remaining chakra and the player's Lightning skill points. DK = dragon kills.

| Jutsu | Cost | Effect |
|---|---|---|
| Raigeki no Yoroi | 1 | 5 rounds, 20% damage shield |
| Raikyuu | 3 | 10 rounds, 1 hit of 5–15 |
| Raiton: Hiraishin | 6 | 1 hit of 60–80 + DK |
| Ikazuchi no Kiba | 10 | 5 rounds, area hit of 15–30 + DK |
| Raizou Ikazuchi wo Utte | 15 | 10 rounds, 1–4 hits of 15–30 + DK |
| Raiton: Kaminari Shibari | 16 | 3 rounds invulnerable, hit of 5–15 |
| Rairyuu no Tatsumaki | 18 | 5 rounds, 2–6 area hits of 30–60 + DK |
| Ikazuchi Hakai | 23 | area hit of 180–220 + DK |

- The cost is added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None (stored in `specialtysystem` prefs).

## Hooks
- `specialtysystem-register` – adds the Lightning record (DK minimum 9).

The core calls `specialtysystem_lightning_fightnav()` and `specialtysystem_lightning_apply()` directly.

## Database & files
Uses the core's `specialtysystem` table; uninstall removes this module's row.

## Notes
- Needs the Shinobi Legends `specialtysystem` core; a megauser must click **Refresh Specialty System Add-Ons** in the grotto after installing.
- Registration uses the misspelt key `dragonkill-active` (harmless).
- The charged cost comes from the fight link; the apply step does not check the chakra again and counts on the menu.
