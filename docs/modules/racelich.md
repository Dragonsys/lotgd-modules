# Race - Lich

`classic-lotgd/racelich.php` · **Category:** Races · **Version:** 1.2 · **Author:** Sneakabout, altered by Enderandrew
**Requires:** racevampire 1.0, alignment 1.71 (install also refuses without `racevampire`)
**Source:** Races__racelich.zip from dragonprime-reborn.ca

## Summary
An evil undead race that lives in the Vampire city. Liches are physically weak (less defense, take more damage) but gain an extra specialty level every time they beat their trainer.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 10) and `cost` unspent donation points (checked, not spent). Home city is the Vampire village (`racevampire`) or the capital; the player is moved there.
- **Setrace:** -5 alignment (if `alignment` is active) each time the race is chosen.
- **New day:** permanent "Lich's Weakness" buff: defense ×0.85, enemy damage ×1.05 (PvP and training).
- **Training victory:** +1 specialty level ("forbidden lore").
- **PvP:** intended to make a Lich defender weaker (less defense and 10% less health).
- **Mine:** `minedeathchance`% (default 95), with a custom escape message.
- **Character stats:** "Race: Lich". **Lodge points list:** shows the DK/donation requirement.
- Uninstall resets Liches to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine | 95 |
| mindk | Dragon kills needed before the race is available | 10 |
| cost | Donation points needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection, alignment, home city.
- `newday` — weakness buff.
- `training-victory` — extra specialty level.
- `pvpadjust` — defender penalty.
- `charstats`, `pointsdesc`, `raceminedeath`.

## Database & files
No tables. `modules/racelich/readme.txt` is the original readme.

## Notes
- `pvpadjust` changes the global `$badguy` instead of `$args`, so the PvP penalty likely has no effect.
- `pointsdesc` tests an undefined `$cost`, so it only shows the requirement when `mindk` > 0.
- No `racenames` hook.
