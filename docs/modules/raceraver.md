# Race - Raver

`classic-lotgd/raceraver.php` · **Category:** Races · **Version:** 1.0 · **Author:** Justin (Diego) Holland based on Lycan by Lord Zeus & Twisted & Perelda
**Requires:** racegoth 1.0; `alignment` optional
**Source:** Races__raceraver.zip from dragonprime-reborn.ca

## Summary
A copy of `racelycan` re-themed as party-going Ravers living in the Goth village. It inherits the Lycan's bugs (about ×4 attack, alignment loss for every player) and adds a crash: its new-day code calls a function from `raceLycan`.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `raceraver` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 50). Home city is the `racegoth` village (or the capital); the player is moved there.
- **New day (all players):** if `alignment` is active, every player loses `alignment-loss` alignment (default 1).
- **New day (Ravers):** permanent "Glow Sticks" buff with attack modifier `4 + (4 + floor(attack / atk-divider)) / attack` — about four times normal attack.
- **Mine:** `minedeathchance`% (default 25), with a custom escape message.
- **Character stats:** "Race: Raver".
- Uninstall resets Ravers to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance to die in the mines (0-100) | 25 |
| mindk | Dragon kills required before the race is available | 50 |
| atk-divider | Attack is divided by this value to give the buff | 4 |
| alignment-loss | Alignment lost on new day (needs `alignment`) | 1 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — alignment loss (everyone) and Glow Sticks buff.
- `charstats`, `raceminedeath`.

## Database & files
No tables.

## Notes
- **Bug:** the Raver new day calls `raceLycan_checkcity()`; unless `raceLycan` is loaded in that request this is a fatal "undefined function" error.
- **Bug:** the alignment loss sits outside the race check, so every player loses alignment each new day (doubling up if `raceLycan` is also active).
- **Balance:** the buff formula starts at 4 instead of 1 (about ×4 attack); `rounds => -4` and `allowinpvp/allowintrain => 4` were meant to be -1/1.
- The race is stored as lowercase "raver"; uninstall matches 'Raver' (works only with case-insensitive collation) and reads a nonexistent `villagename` setting.
- No `racenames` hook.
