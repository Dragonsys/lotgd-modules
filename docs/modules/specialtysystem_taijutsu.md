# Specialty System - Taijutsu

`classic-lotgd/specialtysystem_taijutsu.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An add-on specialty ("Taijutsu", hand-to-hand combat) for the Shinobi Legends specialty system, with kicks, counters and a two-step combo, paid from the daily chakra pool.

## Resurrection compatibility
**Not planned for conversion.** It is a skill tree for the Shinobi Legends specialty system, which is not planned.

## What it does
- Registers as **Taijutsu** (colour `` `@ ``, "Power of the body!") with no dragon-kill or stat requirement, so new characters can pick it.
- In combat it adds a "Taijutsu" block. Usable chakra is the smaller of remaining chakra and the player's Taijutsu skill points. "S" below = strength − 10.

| Skill | Cost | Effect |
|---|---|---|
| Kousa Ho | 1 | 1 round, enemy attack 0, counter hit of level to 2×level |
| Gouken | 3 | 5 rounds, attack ×1.3 |
| Kage Buyou | 5 | 2 rounds invulnerable; enables the two combos below |
| Konoha Senpuu | 6 | 1 hit of 20–40 + S |
| Konoha Daisenpuu | 8 | 4 area hits of 15–30 + S |
| Konoha Gouriki Senpuu | 10 | 4 area hits of 30–40 + S |
| Shishi Rendan | 12 | needs Kage Buyou active: 4 hits of 60–90 + S, ends Kage Buyou |
| Hayabusa Otoshi | 15 | needs Kage Buyou active: 1 hit of 100–150 + 2S, ends Kage Buyou |

- The cost is added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None (stored in `specialtysystem` prefs).

## Hooks
- `specialtysystem-register` – adds the Taijutsu record (DK minimum 0).

The core calls `specialtysystem_taijutsu_fightnav()` and `specialtysystem_taijutsu_apply()` directly.

## Database & files
Uses the core's `specialtysystem` table; uninstall removes this module's row.

## Notes
- Needs the Shinobi Legends `specialtysystem` core; a megauser must click **Refresh Specialty System Add-Ons** after installing. Damage uses Shinobi Legends' `strength` stat, which stock 1.1.x lacks (S would then be −10).
- If a combo fails because Kage Buyou has worn off, the code sets `$cost=0` but then charges `httpget('cost')` anyway, so the player still pays.
- Not to be confused with `specialtyTaijutsu`, a separate old-style specialty.
- Registration uses the misspelt key `dragonkill-active` (harmless).
