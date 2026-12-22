# Rasse - Echse (Race - Lizard)

`classic-lotgd/raceechse.php` · **Category:** Races · **Version:** 1.0 · **Author:** Oliver Wellinghoff
**Requires:** racehuman (checked at install)
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
A German lizard-folk race ("Echse") that lives in the Human village and sometimes regenerates after forest fights by shedding its skin. Part of the German "Fertigkeiten" (skills) system package, but it does not depend on it. All player text is German.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `raceechse` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Install:** refuses unless `racehuman` is installed.
- **Race choice:** always offered. With `cities`, home city and location become the Human village (capital if inactive).
- **Forest victory regeneration:** after a forest win with HP at or below 75% of max, roll 0–100: up to `chance-halb` (5) heals half of the missing HP; above that and up to `chance-halb` + `chance-ganz` (8 total) heals fully.
- **Mine:** `minedeathchance`% (50), with a German save message.
- The license header asks anyone using the Fertigkeiten files to publish their changes and email the authors the server address.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine | 50 |
| chance-halb | Percent chance to regenerate 50% after a fight when HP ≤ 75% (5–10) | 5 |
| chance-ganz | Percent chance to regenerate fully after a fight when HP ≤ 75% (0–5) | 3 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `battle-victory` — regeneration chance.
- `raceminedeath` — mine death chance.
- `charstats` — shows the race.

## Database & files
None. Uninstall resets Echse players to unknown race.

## Notes
- `raceechse_checkcity()` is declared inside the `switch` after a `break`, so it is never defined (nor called); home city is only set when the race is chosen.
- `$resline` is not declared global, so resurrection info is dropped from the race link; the `<a>` tag is never closed.
- Not registered for `racenames` or `newday`; no daily buff.
- Comments are in a legacy single-byte encoding (umlauts show as replacement characters in UTF-8 editors).
