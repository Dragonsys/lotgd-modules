# Local Statues

`classic-lotgd/localstatues.php` · **Category:** Village · **Version:** 1.0 · **Author:** Ben Wong
**Requires:** racedwarf 1.0, raceelf 1.0, racehuman 1.0, racetroll 1.0, cities 1.0
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
A flavour addition to the race villages: each core race town shows a local artisan making a likeness of the most recent dragon slayer of that race. Purely cosmetic.

## What it does
- When a player kills the dragon, their account id is stored as the hero for their race: Dwarf → dwarf hero, Elf → elf hero, Human → human hero, Troll → troll hero. Felynes count as human heroes if `includecats` is on, Storm Giants as dwarf heroes if `includegiants` is on.
- In the race villages (names read from each race module's `villagename` setting, not in the capital), a short text appears with the hero's current name:
  - Dwarf town: a dwarf carving a gem.
  - Elf town: an elf woodcrafter whittling wood.
  - Human town: a painter on the sidewalk.
  - Troll town: a troll shaping mud.
- The hero's name is cached and the cache is cleared on a new hero or when the hero changes name.

## Settings
| Setting | Description | Default |
|---|---|---|
| dwarfhero | Account id of the hero shown in Qexelcrag | 0 |
| elfhero | Account id of the hero shown in Glorfindal | 0 |
| humanhero | Account id of the hero shown in Romar | 0 |
| trollhero | Account id of the hero shown in Glukmoore | 0 |
| includecats | Include Felynes with the Human heroes? | No |
| includegiants | Include Storm Giants with the Dwarven heroes? | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| homecity | The player's home city at time of DK (never written) | (empty) |

## Hooks
- `village` – statue text in race villages.
- `dk-preserve` – records the new hero by race.
- `namechange` – clears the cached hero name.

## Database & files
Reads `accounts.name` (cached as `dwarfhero`, `elfhero`, `humanhero`, `trollhero`). No tables.

## Notes
- The hero is chosen by race, not by home city; the `homecity` pref and the `get_module_pref("homecity", "cities")` call are unused.
- The four hero settings have no field type in their definition, so they appear as plain text fields in the editor.
- Non-core races produce a debug message on every dragon kill.
