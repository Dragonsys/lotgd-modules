# Specialty System - Maito Kekkei Genkai

`classic-lotgd/specialtysystem_kekkei_genkai_maito.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
The "Hard Work" / Eight Gates (Hachimon Tonkō) bloodline for the Shinobi Legends specialty system. Hidden and not selectable; players who earned it through `circulum_maito` can open the gates one by one in combat for large attack/defence boosts paid with HP, and unlock powerful finishing moves.

## Resurrection compatibility
**Not planned for conversion.** The bloodline is earned through `circulum_maito`, and the Circulum Vitae rebirth system with all its add-ons is left unconverted.

## What it does
- Registered as "Kekkei Genkai Hachimon Tonkou" with DK minimum -1 and `noaddskillpoints` (uses total chakra).
- Shown when the player has chakra left and `circulum_maito`'s `stack` pref is above 0. Gates open in order; only the next gate is offered. Gates 6–8 need stack ≥2.

| Gate | Cost | Needs | Effect (replaces previous gate buff) |
|---|---|---|---|
| 1 Kaimon | 1 | – | attack ×1.5, defence ×1.2, lose 10% of current HP per round |
| 2 Kyūmon | 1 | – | 10 rounds, regen = level; HP refilled to max |
| 3 Seimon | 2 | DK >1 | attack ×1.7, defence ×1.5, 13% HP drain per round |
| 4 Shōmon | 2 | DK >2 | attack ×1.8, defence ×1.7, 16% drain |
| 5 Tomon | 3 | DK >2 | attack ×2.0, defence ×2.5, 19% drain |
| 6 Keimon | 3 | DK >4 | attack ×3.0, defence ×2.6, 22% drain |
| 7 Kyōmon | 4 | DK >6 | attack ×3.0, defence ×2.7, 18% drain; HP refilled to max |
| 8 Shimon | 5 | DK >15 | 20 rounds, attack ×4, defence ×3.5; HP set to at most 10 and -1 permanent max HP (if above level×10 + 5×HP dragon points) |

  The drain is a fixed amount computed from HP at the moment the gate opens.
- Techniques (DK = dragon kills, stage = current gate):
  - Omote Renge (1, any gate): 10 rounds, DK+25 to DK+40 per round.
  - Saikyō Gouken (1, any gate, Hyuuga bloodline with Byakugan active): 10 rounds, attack ×2, DK+40 to DK+60.
  - Saikyō Renda (1, any gate, Uchiha bloodline with Sharingan/Susanoo buff): 10 rounds, defence ×2, DK+40 to DK+60.
  - Ura Renge (3, gate 3+): one hit of DK+100 to DK×stage+500.
  - Konoha Ryūjin (3, gate 4+): 15 rounds, 3–5 area hits of DK+40 to DK+60.
  - Asa Kujaku (4, gate 6+): 3 rounds, 10–20 area hits of DK+50 to DK×stage+50.
  - Hirudora (0, gate 7+): area hit of DK+400 to DK×stage+1000; costs 50 HP, and if HP is then 50 or less it is set to 10 and the gates close.
  - Sekizō (0, gate 8): 5 rounds, area hit of DK+200 to DK×stage+800; costs 70 HP, same closing rule at 70.
  - Yagai (0, gate 8): area hit of DK+5000 to DK×stage+10000; HP set to 1, -1 permanent max HP (same floor as gate 8) and the gates close.
- Close the Gates (0): removes the gate buff.
- Costs are added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None. Reads `stack` from `circulum_maito`, `circulum_hyuuga` and `circulum_uchiha`.

## Hooks
- `specialtysystem-register` – registers the hidden bloodline record.

The core calls `..._fightnav()` and `..._apply()` directly.

## Database & files
Uses the core's `specialtysystem` table. No files.

## Notes
- Depends on the Shinobi Legends `specialtysystem` core and `circulum_maito`; combo moves read buffs from the Hyuuga and Uchiha bloodline modules. A megauser must click **Refresh Specialty System Add-Ons** after installing.
- Bug: the uninstall function is misnamed (`specialtysystem_kekkei_genkai_maitospecialtysystem_kekkei_genkai_maito_uninstall`); on stock 1.1.x core uninstalling causes a fatal "undefined function" error.
- The Uchiha check looks for `kekkai_genkai_uchiha_2` (typo for `kekkei_genkai_uchiha_2`).
- The "gates have closed" guard (`!has_buff(...) && $stage>1`) can never be true, since stage is 0 without the buff.
- Gate buffs 1 and 3–7 have `rounds` -1 and no `expireafterfight`, so they and their HP drain carry over into later fights until closed or the day ends.
- Hirudora, Sekizō and Yagai cost no chakra and can be repeated every round while the gate is open (Hirudora as long as HP stays above 100); a strong balance concern. Gates 2 and 7 also fully heal mid-fight.
- The `drain` value comes from the fight link's query string (protected by forced navigation).
