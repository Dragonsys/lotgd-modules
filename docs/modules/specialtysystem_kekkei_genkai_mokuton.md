# Specialty System - Mokuton

`classic-lotgd/specialtysystem_kekkei_genkai_mokuton.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** ShinobiIceSlayer, based on work by Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
The Senju wood-release bloodline (Mokuton) for the Shinobi Legends specialty system. Hidden and not selectable; its fight skills appear for players who earned the Senju bloodline through `circulum_senju`.

## Resurrection compatibility
**Not planned for conversion.** The Senju bloodline comes from `circulum_senju`, and the whole Circulum Vitae rebirth system is left unconverted.

## What it does
- Registered as "Mokuton" with DK minimum -1 and `noaddskillpoints` (uses total chakra).
- Shown when the player has chakra left and `circulum_senju`'s `stack` pref is above 0. While the Jukai Kotan forest is active, the four basic skills cost half (minimum 1); higher stack lowers some base costs by 1 (Henge at stack ≥3, the others at stack ≥4).

| Skill | Base cost | Effect |
|---|---|---|
| Moku Henge | 2 | 2 rounds, enemy attack ×0.7 |
| Moku Joheki | 4 | 2 rounds, defence ×1.3 |
| Shichuro | 6 | 3 rounds, enemy attack ×0.7, enemy defence ×1.1 |
| Moku Bunshin | 9 | a wood clone companion with the player's current HP and half their attack/defence, gone after the fight |
| Mokuton Hijutsu: Jukai Kotan | 10 | stack ≥2, not active: 15×stack rounds, defence ×1.5, enemy attack ×1.15 |
| Jubaku Eisou | 5 | stack ≥2, Jukai Kotan active: rest of fight, enemy defence ×0.5, attack ×0.9 |

- If the forest ran out between showing the nav and using a halved-cost skill, the skill fails with "You have lost the strength of the forest" and costs nothing. Costs are added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None. Reads `circulum_senju`'s `stack` pref.

## Hooks
- `specialtysystem-register` – registers the hidden bloodline record.

The core calls `..._fightnav()` and `..._apply()` directly.

## Database & files
Uses the core's `specialtysystem` table. No files.

## Notes
- Depends on the Shinobi Legends `specialtysystem` core and `circulum_senju`. A megauser must click **Refresh Specialty System Add-Ons** after installing.
- Bug: the uninstall function is misnamed (`specialtysystem_kekkei_genkai_mokutonspecialtysystem_kekkei_genkai_mokuton_uninstall`); on stock 1.1.x core uninstalling causes a fatal "undefined function" error.
- The Jukai Kotan link is built as `cost=10active=...` (missing `&`); the cost still parses as 10, so it works by accident.
- The kanji in the nav labels were lost in this copy and show as `??`.
- The halved cost is carried in the link (`cost`, `active`) and not worked out again when the skill is applied, so the menu is trusted.
