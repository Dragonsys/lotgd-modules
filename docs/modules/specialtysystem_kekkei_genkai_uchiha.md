# Specialty System - Uchiha

`classic-lotgd/specialtysystem_kekkei_genkai_uchiha.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
The Uchiha bloodline (Sharingan, Mangekyō, Susanoo) for the Shinobi Legends specialty system. Hidden and not selectable; its fight skills appear for players who earned the bloodline through `circulum_uchiha`, with the Susanoo forms unlocked by the `susanoo` module's seal level.

## Resurrection compatibility
**Not planned for conversion.** Its bloodline comes from `circulum_uchiha`, which belongs to the Circulum Vitae rebirth system that I am leaving unconverted.

## What it does
- Registered as "Kekkei Genkai Uchiha" with DK minimum -1 and `noaddskillpoints` (uses total chakra). "stack" = `circulum_uchiha`'s `stack` pref, DK = dragon kills. Many effects are scaled by a factor f = 1/(1+log10(stack)).
- Skills:

| Skill | Cost | Condition | Effect |
|---|---|---|---|
| Sharingan (1–3 tomoe) | 1 | no Mangekyō/Eternal active | lasting buff: enemy attack/defence ×0.9f |
| Mangekyō Sharingan | 3 | stack ≥2, Sharingan active, DK >10, no Susanoo seal | replaces Sharingan: enemy attack/defence ×0.7f |
| Eternal Mangekyō Sharingan | 3 | as above but Susanoo seal ≥1 | replaces Sharingan: enemy attack/defence ×0.7/f |
| Skeletal / Humanoid / Armored / Perfect Susanoo | 3 / 6 / 9 / 15 | Eternal active, DK >10, seal ≥1/2/3/4 | 15 rounds, attack and defence ×1.5/f, 1.8/f, 2/f, 2/f, plus 3 small area hits per round |
| Sofūshasen no Tachi | 4 | any Sharingan form, DK >1 | 1 round, enemy attack ×0.7f, defence ×0.1f |
| Amaterasu | 10 | Mangekyō or Eternal, DK >10 | 2 rounds, 2 hits of 2×DK×stack+1 to 2×DK×stack+level |
| Tsukuyomi | 10 | Mangekyō or Eternal, DK >8 | 15 rounds, same damage per round, enemy attack/defence ×0.5f |
| Deactivate Sharingan | 0 | any Sharingan form | removes the eye buffs |

- The eye buffs have `rounds` -1 and no `expireafterfight`, so they stay on across fights until deactivated or cleared at new day. Costs are added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None. Reads `circulum_uchiha`'s `stack` and `susanoo`'s `hasseal` prefs.

## Hooks
- `specialtysystem-register` – registers the hidden bloodline record.

The core calls `..._fightnav()` and `..._apply()` directly.

## Database & files
Uses the core's `specialtysystem` table. No files.

## Notes
- Depends on the Shinobi Legends `specialtysystem` core, `circulum_uchiha` and (for Susanoo) the `susanoo` module. Its buffs unlock combo moves in the Kaguya and Maito bloodline modules. A megauser must click **Refresh Specialty System Add-Ons** after installing.
- Bug: the uninstall function is misnamed (`specialtysystem_kekkei_genkai_uchihaspecialtysystem_kekkei_genkai_uchiha_uninstall`); on stock 1.1.x core uninstalling causes a fatal "undefined function" error.
- Eternal Mangekyō uses 0.7/f instead of 0.7×f, so at stack 3 and up it makes the enemy stronger (×1.03 at stack 3) rather than weaker.
- Susanoo buffs set the minimum damage above the maximum (e.g. min 2+level, max 1); the game's random function swaps them, so the hits are small.
- When the player has no chakra left, the "Deactivate Sharingan" branch uses variables that are only set in the other branch, so the option never appears then.
