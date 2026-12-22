# Specialty System - Hyuuga Kekkei Genkai

`classic-lotgd/specialtysystem_kekkei_genkai_hyuuga.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
The Hyuuga bloodline (Byakugan and Gentle Fist) for the Shinobi Legends specialty system. It is a hidden, non-selectable specialty whose fight skills appear only for players who earned the Hyuuga bloodline through `circulum_hyuuga`.

## Resurrection compatibility
**Not planned for conversion.** Its bloodline comes from `circulum_hyuuga`, and I am leaving the Circulum Vitae rebirth system and all its add-ons unconverted.

## What it does
- Registered as "Kekkei Genkai Hyuuga" with DK minimum -1 (never on the choice page) and `noaddskillpoints` (uses the player's total chakra).
- The fight block appears when the player has chakra left and `circulum_hyuuga`'s `stack` pref (bloodline level) is above 0. "stack" below means that level.

| Skill | Cost | Condition | Effect |
|---|---|---|---|
| Byakugan | 1 | – | 20 rounds, enemy attack and defence ×(0.8 / stack) |
| Jyūken | 1 | Byakugan active | 1 hit of DK×stack+1 to DK×stack+level |
| Hakke Rokujyūyonshō | 1 | Byakugan active | 64 hits of DK×stack/25+5 to max(2, DK×stack/25+level/3) |
| Hakkeshō Kaiten | 1 | Byakugan active | 10 rounds, max(level,3) area hits of level×stack+1 to level×stack+level |
| Hakke Hyakunijyūhasshō | 3 | Byakugan active | 128 hits, same damage range as the 64-hit version |

- If a Byakugan-only skill is used without Byakugan active, the player gets a message and is not charged. Costs are added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None. Reads `circulum_hyuuga`'s `stack` pref.

## Hooks
- `specialtysystem-register` – registers the hidden bloodline record.

The core calls `..._fightnav()` and `..._apply()` directly.

## Database & files
Uses the core's `specialtysystem` table. No files.

## Notes
- Depends on the Shinobi Legends `specialtysystem` core and `circulum_hyuuga`. A megauser must click **Refresh Specialty System Add-Ons** in the grotto after installing. The Byakugan buff (`kekkei_genkai_hyuuga_1`) also unlocks a combo skill in `specialtysystem_kekkei_genkai_kaguya`.
- Bug: the uninstall function is misnamed (`specialtysystem_kekkei_genkai_hyuugaspecialtysystem_kekkei_genkai_hyuuga_uninstall`); on stock 1.1.x core uninstalling causes a fatal "undefined function" error and the row stays in `specialtysystem`.
- All four attack skills cost very little for their damage, especially the 64/128-hit skills at high DK; a balance concern, not a code bug.
- Both 64- and 128-hit skills use buff key `kekkei_genkai_hyuuga_3`, so one replaces the other.
