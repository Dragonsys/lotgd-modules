# Race - Greedy Dwarf

`classic-lotgd/racegreedydwarf.php` · **Category:** Races · **Version:** 1.0 · **Author:** Michael Tartre
**Requires:** `racedwarf` must be installed (install refuses otherwise)
**Source:** Races__racegreedydwarf.zip from dragonprime-reborn.ca

## Summary
A Dwarf variant whose attack bonus is meant to grow with the gold on hand, and which earns extra creature gold. As written the buff function is broken (it uses undefined variables) and on PHP 8 likely crashes for players of this race.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `racegreedydwarf` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 5). Home city is the Dwarf village (`racedwarf`) or the capital; the player is moved there.
- **Buff (intended):** "Need for Gold", attack modifier `base_val + round(sqrt(gold on hand) / divide, 1)`, refreshed on new day, every village visit and every creature encounter (PvP yes, training no).
- **Forest fights:** creature gold ×`moregold` (default 1.2).
- **Mine:** `minedeathchance`% (default 2) chance to die, with a custom escape message.
- **Character stats:** "Race: Greedy Dwarf".
- A run op `ale` ("Great Kegs of Ale", fires the `ale` hook) exists but nothing links to it.
- Uninstall resets the race to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance to die in the mine (0-100) | 2 |
| divide | Square root of gold on hand is divided by this to give the buff | 500 |
| mindk | Dragon kills needed before the race is available | 5 |
| moregold | Factor creature gold is multiplied by | 1.2 |
| base_val | Minimum value for the attack bonus | 1 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday`, `village` — refresh the buff.
- `creatureencounter` — gold multiplier, refresh the buff.
- `charstats` — race line.
- `raceminedeath` — mine death chance.

## Database & files
No tables. Uninstall updates `accounts`.

## Notes
- **Bug:** `racegreedydwarf_refresh_buff()` declares neither `global $session` nor `$divide`, so it computes `sqrt(0) / null`. On PHP 7 that is a division-by-zero warning (NAN modifier); on PHP 8 it throws `DivisionByZeroError`, breaking new day, village and forest pages for Greedy Dwarves.
- `moregold` and `base_val` are declared `int`, so a decimal like 1.2 may not survive editing in the settings form.
- The race name is passed through `translate_inline`, so a translated name would no longer match stored races.
- No `racenames` hook, so the race is missing from race lists that use it.
- Uninstall reads a nonexistent `villagename` setting, so it moves nobody.
