# Specialty - Waldläufer (Ranger, Fertigkeiten version)

`classic-lotgd/specialtywaldlaeufer.php` · **Category:** Specialties · **Version:** 0.96 · **Author:** Michael Jandke
**Requires:** fertigkeiten 1.0, alignment 1.13
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
A German forest-ranger specialty (code `WA`) from the "Fertigkeiten" package. It needs minimum Archery (Bogen) and Sneaking (Schleichen) skill values and a non-evil alignment. All text is in German.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. A new specialty with the code `WA` has no place in the core, which accepts only `DA`, `MP` and `TS`. The checks that stop it are in `lib/newday_daily.php:96-97`, `lib/specialty_onboarding.php:13-21` and `lib/specialty_combat.php:58-62`.

## What it does
- **Choosing:** offered at new day if the player has `mindk` dragon kills, `bogen` at least `minbogen`, `schleichen` at least `minschleichen`, and (with alignment active) alignment not below the alignment module's `evilalign` threshold. The same checks gate `specialtynames`, so the specialty only appears elsewhere (e.g. Cedrik's specialty change) when eligible.
- **Fight skills** (hidden while the player's alignment is evil):
  - Gezielter Schuss / Aimed shot (1) – one hit for attack x0.75–1.5; 5% chance of a critical hit for attack x1.5–3.
  - Tierische Hilfe / Animal help (2) – a random animal (wolf, bear, eagle, monster squirrel, giant snake) hits for 1 to level x3, 5 rounds.
  - Verstecken / Hide (3) – enemy attack x0, 5 rounds.
  - Mehrfachschuss / Multi-shot (5) – 3 arrows per round, up to level x2.5 + DKs/5 damage, 5 rounds.
- **New day:** uses = skill/3 + 1. An evil player gets a message that the gods withdraw their powers, but the uses are still granted (links stay hidden until alignment improves).
- **Library:** adds a "Waldläufer" chapter to the `biblio` module's specialty section.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the Waldläufer is available | 0 |
| minbogen | Minimum Archery (Bogen) value | 50 |
| minschleichen | Minimum Sneaking (Schleichen) value | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Levels as Waldläufer | 0 |
| uses | Uses as Waldläufer | 0 |

## Hooks
- `biblio-spec` – lore chapter.
- `choose-specialty`, `set-specialty` – gated offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links (hidden if evil) and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames` (gated), `specialtycolor`, `specialtymodules` – code `WA`, colour `` `@ ``.
- `dragonkill` – resets skill/uses.

## Database & files
No tables. Needs `lib/fert.php` from the fertigkeiten package (in this repo at `modules/fertigkeiten/lib/fert.php`). Uninstall clears `WA`.

## Notes
- `apply-specialties` never checks alignment itself; it counts on the links being hidden.
- The new-day message mentions `specialtybonus` uses, but only 1 is added.