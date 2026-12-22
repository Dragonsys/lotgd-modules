# Specialty - Medical Ninjutsu

`classic-lotgd/specialtyMedNinjutsu.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Oliver, based on Dark Arts by Eric Stevens
**Requires:** None (optionally reads the alignment module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A healing-focused specialty (code `MN`) in the classic one-module-per-specialty style. On Shinobi Legends it was retired: players can no longer pick it at the new day, but existing characters keep its skills.

## Resurrection compatibility
**Not planned for conversion.** Shinobi Legends has already retired this specialty, so I am not converting it.

## What it does
- **Choosing**: the `choose-specialty` handler starts with `break`, so it is never offered. Only characters whose specialty is already `MN` use it.
- **Skill and uses**: each specialty level-up adds a skill point; every 3rd point gives an extra use. At each new day uses = skill / 3, plus the `specialtybonus` game setting for players with this specialty.
- **Fight skills** (cost in uses):
  - Minor Selfhealing (1) – 5 rounds, heals level+1 HP per round.
  - Poisonous Needles (2) – 5 rounds, enemy attack ×0.3.
  - Major Selfhealing (3) – heals to full, then 10 rounds of regen (level HP per round) with attack ×0.9.
  - Level 5, depending on alignment (if the alignment module is active): evil players get **Attack Inner Organs** (5 rounds, attack ×3.5, defence ×0.9); good players get **Ninpou Sozo Saize** (heals to full, 5 rounds, regen 5×level, attack ×0.9, defence ×3); neutral players get one of the two at random. Without the alignment module it is always Ninpou Sozo Saize.
  - Too few uses: a joke one-round "buff".
- Skill and uses reset to 0 on a dragon kill.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points (labelled "in Ninjutsu") | 0 |
| uses | Uses allowed (labelled "of Ninjutsu") | 0 |

## Hooks
- `choose-specialty` – disabled (immediate `break`).
- `set-specialty` – background text.
- `fightnav-specialties`, `apply-specialties` – skill navs and effects.
- `newday`, `incrementspecialty`, `dragonkill` – uses and skill bookkeeping.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `MN`, name "Medical Ninjutsu", colour `` `! ``.

## Database & files
None. Reads alignment's `evilalign`/`goodalign` settings and `alignment` pref directly.

## Notes
- **Bug:** uninstall resets the specialty of players with `DA` (Dark Arts / Ninjutsu), not `MN`, so uninstalling it hits the wrong players and leaves `MN` players with a dead specialty.
- Major Selfhealing and Ninpou Sozo Saize set hitpoints to maximum instantly, on top of their regen buffs.
- Whether level 5 is the offensive or healing version is decided by the `e=1` flag in the nav URL, protected by forced navigation.
