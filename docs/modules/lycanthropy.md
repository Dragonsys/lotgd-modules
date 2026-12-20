# Lycanthropy

`classic-lotgd/lycanthropy.php` · **Category:** Mutations · **Version:** 1.0 · **Author:** Eric Stevens & JT Traub
**Requires:** moons 1.0, mutagens 1.0
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
A pathogen for the `mutagens` system: during a full moon, players can be bitten by a great wolf in the forest and become werewolves, gaining permanent combat regeneration. The infection lasts until something clears the mutagens `pathogen` pref, and the buff replaces the player's racial buff.

## What it does
- **Active days:** the pathogen counts as active while any of the three moons (from the `moons` module) is between 50% and 62% of its cycle (full moon).
- **Infection** (via the mutagens forest event): a wolf bites the player; the text says they lose a third of their max HP (see Notes).
- **Effects** for infected players (`pathogen` = "Lycanthropia"):
  - New day: transformation text and a permanent buff "Lycanthropia" that regenerates round(level/2) HP per combat round, also in PvP.
  - Every village visit: "You feel a blood lust." and the same buff re-applied.

## Settings
None.

## Player preferences
None (uses the `pathogen` pref of `mutagens`).

## Hooks
- `newday` – transformation text and buff.
- `village` – blood-lust text and buff.
- `mutagens-pathogens` – adds "Lycanthropia" when a moon is full.
- `mutagens-infect` – the wolf attack text.

## Database & files
None. Reads `moon1place`…`moon3place` and `moon1cycle`…`moon3cycle` settings of `moons`.

## Notes
- The buff is applied under the name `racialbenefit`, which overwrites the player's race buff (e.g. Dwarf or Elf bonuses) every new day and village visit.
- `$session` is not declared global in `lycanthropy_dohook()`, so the bite's HP loss is never applied and the weapon name in the text is blank.
- There is no cure in this module or in `mutagens`.
