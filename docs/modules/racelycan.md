# Race - Lycan

`classic-lotgd/raceLycan.php` · **Category:** Races · **Version:** 1.0 · **Author:** Lord Zeus & Twisted & Perelda
**Requires:** `racevamp` must be installed (install refuses otherwise); `alignment` optional
**Source:** Races__raceLycan.zip from dragonprime-reborn.ca

## Summary
A half-vampire, half-werewolf race for veteran players (50 DKs by default) living in the Vampire village. Its attack buff is far stronger than it looks (roughly ×4 attack), and its alignment penalty hits every player, not just Lycans.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 50). Home city is the `racevamp` village or the capital; the player is moved there.
- **New day (all players):** if `alignment` is active, every player loses `alignment-loss` alignment (default 1).
- **New day (Lycans):** permanent "Wrath" buff with attack modifier `4 + (4 + floor(attack / atk-divider)) / attack`, i.e. about four times normal attack plus a few points (PvP and training).
- **Mine:** `minedeathchance`% (default 25), with a custom escape message.
- **Character stats:** "Race: Lycan".
- Uninstall resets Lycans to "unknown".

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
- `newday` — alignment loss (everyone) and Wrath buff.
- `charstats`, `raceminedeath`.

## Database & files
No tables. `modules/raceLycan/Credits.txt` (duplicated in `modules/racelycan/`) lists the authors.

## Notes
- **Balance bug:** the buff formula starts at 4 instead of 1, so Lycans get about 4× attack. The buff also uses `rounds => -4` and `allowinpvp/allowintrain => 4` (meant to be -1/1); -4 still behaves as permanent.
- **Bug:** the alignment loss sits outside the race check, so every player on the server loses alignment each new day while this module is active.
- The module name has a capital letter (`raceLycan`), which is easy to get wrong on case-sensitive file systems.
- Uninstall reads a nonexistent `villagename` setting, so it moves nobody. No `racenames` hook.
