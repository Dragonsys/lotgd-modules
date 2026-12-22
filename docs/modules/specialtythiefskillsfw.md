# Specialty - Diebeskünste (Thieving Skills, Fertigkeiten version)

`classic-lotgd/specialtythiefskillsfw.php` · **Category:** Specialties · **Version:** 1.02 · **Author:** Eric Stevens, mod by Michael Jandke
**Requires:** fertigkeiten 1.0, alignment 1.13
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
A German replacement for the core Thieving Skills specialty, part of the "Fertigkeiten" skill system. It uses the same code `TS` but is only available to players with enough Sneaking (Schleichen) skill who are not of good alignment. All text is in German.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. This is a replacement `TS` specialty, but the core binds `TS` to the bundled `specialtythiefskills` module and its fixed skills. The module uses the code `TS` under another module name, and the core resolves `TS` only from `specialtythiefskills` (`lib/specialty_onboarding.php:13-21`). Combat hard-codes the `TS` skills (Insult, Poison, Hidden, Backstab) in `lib/specialty_combat.php:61`, `src/Game/SpecialtyBuffState.php:115-171` fixes the `TS` buffs to the schema `module-specialtythiefskills`, and `lib/module_manager.php:210` maps `specialty:TS` to the bundled module. The replacement's own skills and gating therefore cannot take effect.

## What it does
- **Choosing:** offered at new day only if the player's `schleichen` skill (from fertigkeiten) is at least `minschleichen` and, with alignment active, their alignment is not above the alignment module's `goodalign` threshold. The same conditions control whether the name is registered in `specialtynames` (so the specialty also only appears in e.g. Cedrik's specialty change when eligible).
- **Fight skills** (hidden while the player's alignment is good):
  - Beleidigen / Insult (1) – enemy attack x0.5, 5 rounds.
  - Waffe vergiften / Poison weapon (2) – attack x2, 5 rounds.
  - Versteckter Angriff / Hidden attack (3) – enemy attack x0, 5 rounds.
  - Angriff von hinten / Backstab (5) – attack x3, defence x2, 5 rounds.
- **New day:** uses = skill/3 + `specialtybonus`. If the player's alignment is good, a German message says they lose their powers, but the uses are still granted (the fight links are just hidden until alignment returns to neutral/evil).
- **Library:** adds a "Diebeskunst" chapter to the `biblio` module's specialty section with a short lore text.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| minschleichen | Minimum Sneaking (Schleichen) value needed for the specialty | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Levels in Thieving Skills | 0 |
| uses | Uses of Thieving Skills | 0 |

## Hooks
- `biblio-spec` – lore chapter in the library.
- `choose-specialty`, `set-specialty` – offer (skill/alignment gated) and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links (hidden for good alignment) and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames` (gated), `specialtycolor`, `specialtymodules` – code `TS`, colour `` `^ ``.
- `dragonkill` – resets skill/uses.

## Database & files
No tables. Needs `lib/fert.php` from the fertigkeiten package (in this repo at `modules/fertigkeiten/lib/fert.php`; it must be in the game's `lib/`). Uninstall clears `TS`.

## Notes
- Uses the same code `TS` as the core `specialtythiefskills`; enable only one of them. Its `specialtymodules` entry even points to `specialtythiefskills`. The companion `specialtywaffenmeister` is meant to replace the core thief as the basic fighter specialty.
- `apply-specialties` does not check alignment again; it counts on the links being hidden.
- The `biblio-spec` hook expects a `biblio` module, which is not in this repo.
