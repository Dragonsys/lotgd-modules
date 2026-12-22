# Specialty System - Kaguya Kekkei Genkai

`classic-lotgd/specialtysystem_kekkei_genkai_kaguya.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Gyururu, based on work by Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
The Kaguya bloodline (Shikotsumyaku, bone manipulation) for the Shinobi Legends specialty system. Hidden and not selectable; its fight skills appear for players who earned the bloodline through `circulum_kaguya`, with extra combo skills for players who also have the Hyuuga or Uchiha bloodline.

## Resurrection compatibility
**Not planned for conversion.** Players only get this bloodline through `circulum_kaguya`, part of the Circulum Vitae rebirth system that stays unconverted.

## What it does
- Registered as "Shikotsumyaku" with DK minimum -1 and `noaddskillpoints` (draws on total chakra).
- Shown when the player has chakra left and `circulum_kaguya`'s `stack` pref is above 0 ("stack" below). DK = dragon kills.

| Skill | Cost | Condition | Effect |
|---|---|---|---|
| Tsubaki no mai | 3 | – | bone sword for the rest of the fight: attack ×1.35, 1 extra hit of level×stack to level×stack+4 per round; replaces Karamatsu |
| Karamatsu no mai | 3 | – | for the fight: defence ×1.35, regen level+2×stack; replaces Tsubaki |
| Teshi Sendan | 6 | – | 8 rounds, 5 hits of DK+40+10×stack to DK+60+10×stack |
| Yanagi no Mai | 7 | – | 8 rounds, 3 area hits, same range |
| Hone Kaiten | 5 | Hyuuga stack >0 and Byakugan active | 3 rounds invulnerable, 3 area hits of level+2×(stack+hyuuga) to level+5×(stack+hyuuga) |
| Sharingan no Mai | 8 | Uchiha stack >0 and a Sharingan/Susanoo buff active | 10 rounds, attack ×1.85, defence ×1.2, 2–4 area hits of DK+60+15×(stack+uchiha) to DK+80+… |
| Tessenka no mai: Tsuru | 10 | stack ≥2, Tsuru not active | 6 rounds invulnerable (enemy bound) |
| Tessenka no mai: Hana | 5 | stack ≥2, Tsuru active | ends Tsuru; one hit of DK+1500 to DK+2500 |
| Sawarabi no Mai | 15 | stack ≥2 | 5 rounds, 7–10 area hits of DK+100 to DK+150 |
| Withdraw your Bones | 0 | meant for Tsubaki/Karamatsu active | intended to remove them (see Notes) |

- Costs are added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None. Reads the `stack` prefs of `circulum_kaguya`, `circulum_hyuuga` and `circulum_uchiha`.

## Hooks
- `specialtysystem-register` – registers the hidden bloodline record.

The core calls `..._fightnav()` and `..._apply()` directly.

## Database & files
Uses the core's `specialtysystem` table. No files.

## Notes
- Depends on the Shinobi Legends `specialtysystem` core and `circulum_kaguya`; combo skills read buffs from `specialtysystem_kekkei_genkai_hyuuga` and `specialtysystem_kekkei_genkai_uchiha`/`susanoo`. A megauser must click **Refresh Specialty System Add-Ons** after installing.
- Bug: "Withdraw your Bones" is broken. The nav check `has_buff('shikotsumyaku1' || 'shikotsumyaku2')` and the apply `strip_buff('shikotsumyaku1' && 'shikotsumyaku2')` pass a boolean, not a buff name, so the option normally never shows and, if used, removes nothing.
- The Sharingan check looks for buff `kekkai_genkai_uchiha_2` (typo; the Uchiha module uses `kekkei_genkai_uchiha_2`), so that half of the condition never matches.
- Karamatsu sets `dmgshield`, but the core buff key is `damageshield`, so its 30% damage shield has no effect.
- Hana deals 1500–2500+ damage in one hit for 5 chakra after a 10-chakra Tsuru; a balance concern.
