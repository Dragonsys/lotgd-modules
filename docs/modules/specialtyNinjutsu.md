# Specialty - Ninjutsu

`classic-lotgd/specialtyNinjutsu.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Ann, based on Dark Arts by Eric Stevens
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Naruto-renamed copy of the core Dark Arts specialty. On Shinobi Legends it was retired: players can no longer pick it at the new day, but existing characters keep its skills. It uses the same specialty code (`DA`) as core Dark Arts, so do not run both.

## Resurrection compatibility
**Not planned for conversion.** A renamed copy of the converted core Dark Arts (`specialtydarkarts`) that uses the same specialty code `DA`, so the two clash.

## What it does
- **Choosing**: the `choose-specialty` handler starts with `break`, so Ninjutsu is never offered. Only characters whose specialty is already `DA` use it.
- **Skill and uses**: each specialty level-up adds a skill point; every 3rd point gives an extra use. At each new day uses = skill / 3, plus the `specialtybonus` game setting for players with this specialty.
- **Fight skills** (cost in uses), same effects as Dark Arts:
  - Skeleton Crew (1) – 5 rounds, level/3+1 minions each hitting for up to level/2+1.
  - Voodoo (2) – one hit for 1.5× to 3× the player's attack.
  - Curse Spirit (3) – 5 rounds, enemy deals half damage.
  - Wither Soul (5) – 5 rounds, enemy cannot attack or defend.
  - Too few uses: a joke one-round "buff".
- Skill and uses reset to 0 on a dragon kill.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Ninjutsu | 0 |
| uses | Uses of Ninjutsu allowed | 0 |

## Hooks
- `choose-specialty` – disabled (immediate `break`).
- `set-specialty` – short background text.
- `fightnav-specialties`, `apply-specialties` – skill navs and effects.
- `newday`, `incrementspecialty`, `dragonkill` – uses and skill bookkeeping.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `DA`, name "Ninjutsu", colour `` `$ ``.

## Database & files
On install converts accounts with old specialty `1` to `DA`. Uninstall clears the specialty of every `DA` player so they choose again.

## Notes
- Uses the same `DA` code and buff names (`da1`…`da5`) as core `specialtydarkarts`; installing both conflicts. `specialtyMedNinjutsu`'s uninstall also clears `DA` players.
- The install migration checks for an `accounts.Ninjutsu` column but drops `darkarts`; in practice the columns do not exist and nothing happens.
- The `set-specialty` text has two empty `output("")` calls left over.
