# Specialty System - Hyouton Kekkei Genkai

`classic-lotgd/specialtysystem_kekkei_genkai_hyouton.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** ShinobiIceSlayer, based on work by Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
The ice-mirror bloodline (Haku's Makyō Hyōshō) for the Shinobi Legends specialty system. It is not a selectable specialty: its fight skills appear only for players who earned the Hyouton bloodline through the `circulum_hyouton` module.

## Resurrection compatibility
**Not planned for conversion.** The Hyouton bloodline comes from the `circulum_hyouton` module, and the Circulum Vitae rebirth system and its add-ons are left unconverted.

## What it does
- Registered as "Kekkei Genkai Hyouton" with DK minimum -1, so it never shows on the specialty choice page, and with `noaddskillpoints`, so it draws on the player's total chakra rather than its own skill points.
- The fight block appears only if the player has chakra left and `circulum_hyouton`'s `stack` pref is above 0 (the bloodline level). Skills:

| Skill | Cost | Condition | Effect |
|---|---|---|---|
| Sensatsu Suishō | 3 | – | 1 round, 10×stack hits of level/2 to level |
| Makyō Hyōshō (7) | 2 | fewer than 21 mirrors | adds 7 mirrors and puts the player "inside" them; enemy attack/defence reduced (×0.7 at 7 mirrors, ×0.6 at 14, ×0.5 at 21) for the fight |
| Enter Mirrors | 1 | mirrors up, not inside | re-enters the mirrors |
| Leave Mirrors | 0 | inside | removes the inside-mirror debuff |
| Mirror Shuffle | 1 | inside | 1 round invulnerable, own attack ×0.5 |
| Sneak Attack | 1 | inside | leaves the mirrors; 1 round, hit for level to 2×level, attack ×1.2, enemy defence ×0.8 |
| Senbon Strike | 3 | inside | 1 round, mirrors/2 area hits of level/2 to level |
| Makyō Hyōshō (21) | 7 | stack ≥2, DK >5, no mirrors | 21 mirrors at once, enemy attack/defence ×0.6 |
| Rapid Senbon Strike | 5 | stack ≥2, 21 mirrors, inside | 1 round, 21 area hits of level/2 to level |

- Mirrors and the inside-mirror state are buffs that end with the fight. Costs are added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None. Reads `circulum_hyouton`'s `stack` pref.

## Hooks
- `specialtysystem-register` – registers the hidden bloodline record.

The core calls `..._fightnav()` and `..._apply()` directly.

## Database & files
Uses the core's `specialtysystem` table. No files of its own.

## Notes
- Depends on the Shinobi Legends `specialtysystem` core and on `circulum_hyouton` (bloodline unlocks via the circulum/rebirth system). A megauser must click **Refresh Specialty System Add-Ons** in the grotto after installing.
- Bug: the uninstall function is misnamed (`specialtysystem_kekkei_genkai_hyoutonspecialtysystem_kekkei_genkai_hyouton_uninstall`), so there is no `specialtysystem_kekkei_genkai_hyouton_uninstall()`. Stock 1.1.x core calls that function unconditionally, so uninstalling the module ends in a fatal "undefined function" error, and the `specialtysystem` row is never removed.
- The charged cost comes from the fight link; skills that need the mirrors re-check that state, but chakra is not re-checked at apply time.
