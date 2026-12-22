# Race - Vampire

`classic-lotgd/racevamp.php` · **Category:** Races · **Version:** 5.01 · **Author:** Chris Vorndran, DaveS modifications, Arieswind fixes
**Requires:** racehuman 1.0
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A Vampire race whose attack bonus grows with the player's favour with Ramius. It is free to choose for players within a dragon-kill window (default 50–69 DKs) and can otherwise be bought in the Hunter's Lodge for a limited number of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The race it adds cannot be played here: once a player picks it, the new day stops working. The module puts a non-bundled race into `accounts.race` through `chooserace`/`setrace`, and the check at `lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source (`resurrection_newday_validate()`) throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** shown if the player's DKs are between `mindk` (default 50) and `maxdk`−1 (default 69), or if they have bought it. Home city is the `racehuman` village; new characters start there.
- **Hunter's Lodge:** "Acquire Vampire Blood (`cost` points)" (default 100). The purchase page checks for enough unspent donation points and that it is not already bought; confirming spends the points, sets `bought`, and immediately turns the player into a Vampire.
- **Duration:** each dragon kill while bought increments `dksince`; after `dklast` (default 12) the purchase expires and the option is no longer offered outside the DK window.
- **Combat buff "Vampiric Elders"** (every new day, permanent, PvP and training): attack increased by about 1 + max(round(favour/`favorratio`), 3) points — at least +4, growing without limit with Ramius favour.
- **PvP:** a Vampire defender gets +1 defence.
- **Mine:** `minedeathchance`% (default 90) death chance; turns into a bat on survival.
- **Points page:** describes the price and duration (only shown to players outside the free DK window).

## Settings
| Setting | Description | Default |
|---|---|---|
| favorratio | Divide favour by this to define the attack buff | 50 |
| minedeathchance | Chance for Vampires to die in the mine | 90 |
| mindk | DKs needed before the race is available | 50 |
| maxdk | Maximum DKs for which the race is available | 70 |
| cost | Cost of race in Lodge points | 100 |
| dklast | After purchase, wears off after this many DKs | 12 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Has the Vampire race been bought | 0 |
| dksince | DKs since the player purchased the race | 0 |

## Hooks
- `chooserace`, `setrace` — race option and home city.
- `newday` — favour-based attack buff.
- `raceminedeath` — mine death chance.
- `pvpadjust` — +1 defence for defenders.
- `racenames` — registers "Vampire".
- `pointsdesc` — points page line.
- `lodge` — purchase link.
- `dragonkill` — counts down the purchase.

## Database & files
None. Uninstall resets `accounts.race` for Vampires.

## Notes
- The Lodge link condition lacks parentheses (`!bought && dk < mindk || dk >= maxdk`), so players at or above `maxdk` see the link even after buying; the purchase page re-checks and refuses.
- The mine save message uses schema `module-racevampire` (another module's name).
- Shares the race name "Vampire" with `racevampire`; installing both gives two competing Vampire races.
