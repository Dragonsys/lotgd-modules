# Specialty - Genjutsu

`classic-lotgd/specialtyGenjutsu.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Ann, based on Mystical Powers by Eric Stevens
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Naruto-renamed copy of the core Mystical Powers specialty. On Shinobi Legends it was retired: players can no longer pick it at the new day, but existing characters keep its skills. It uses the same specialty code (`MP`) as core Mystical Powers, so do not run both.

## Resurrection compatibility
**Not planned for conversion.** A renamed copy of the converted core Mystical Powers (`specialtymysticpower`) that uses the same specialty code `MP`, so the two clash.

## What it does
- **Choosing**: the `choose-specialty` handler starts with `break`, so Genjutsu is never offered. Only characters whose specialty is already `MP` use it.
- **Skill and uses**: each specialty level-up (`incrementspecialty`) adds a skill point; every 3rd point gives an extra use. At each new day uses = skill / 3, plus the `specialtybonus` game setting for players with this specialty.
- **Fight skills** (cost in uses):
  - Regeneration (1) – 5 rounds, heals level HP per round.
  - Earth Fist (2) – 5 rounds, 1 to level×3 damage per round.
  - Siphon Life (3) – 5 rounds, heals 100% of damage dealt.
  - Lightning Aura (5) – 5 rounds, damage shield ×2.
  - Too few uses: a joke one-round "buff".
- Skill and uses reset to 0 on a dragon kill.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Genjutsu | 0 |
| uses | Uses of Genjutsu allowed | 0 |

## Hooks
- `choose-specialty` – disabled (immediate `break`).
- `set-specialty` – background text when the specialty is set.
- `fightnav-specialties`, `apply-specialties` – skill navs and effects.
- `newday`, `incrementspecialty`, `dragonkill` – uses and skill bookkeeping.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `MP`, name "Genjutsu", colour `` `% ``.

## Database & files
On install converts accounts with old specialty `2` to `MP`. Uninstall clears the specialty of every `MP` player so they choose again.

## Notes
- Uses the same `MP` code and buff names (`mp1`…`mp5`) as core `specialtymysticpower`; installing both makes them fight over the same players.
- The install migration is broken: it checks for an `accounts.Genjutsu` column but drops `magic`, and the `elseif` branch repeats the same condition so it never runs. In practice those columns do not exist and nothing happens.
- The level in the `apply-specialties` URL is checked against remaining uses; the URL itself is protected by forced navigation.
