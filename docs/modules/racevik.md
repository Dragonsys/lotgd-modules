# Race - Viking

`classic-lotgd/racevik.php` · **Category:** Races · **Version:** 5.01 · **Author:** Harry Balzitch, DaveS modifications, Arieswind fixes
**Requires:** racehuman 1.0
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A Viking race that is free inside a dragon-kill window (default 28–47 DKs) and can otherwise be bought in the Hunter's Lodge for a limited number of dragon kills. Vikings get extra defence and gems but find less gold and take more damage.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** shown if the player's DKs are between `mindk` (default 28) and `maxdk`−1 (default 47), or if they bought it. Home city is the `racehuman` village.
- **Hunter's Lodge:** "Acquire Viking Blood (`cost` points)" (default 75). The purchase page checks points and that it is not already bought; confirming spends the points, sets `bought` and immediately changes the race. The purchase expires after `dklast` (default 10) dragon kills.
- **Combat buff "Viking Battle Axe"** (new day, 100 rounds, PvP and training): defence +≈2+floor(level/5), enemies deal ×1.25 damage.
- **Gems:** on forest wins at level 15 or below, `gemchance`% (default 5) chance of a gem (logged).
- **Gold:** creature gold reduced by `goldloss`% (default 15).
- **PvP:** a Viking defender gets +2+floor(level/5) defence and −3% HP.
- **Mine:** `minedeathchance`% (default 40).
- **Points page:** price and duration line, shown only to players outside the free DK window.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Vikings to die in the mine (range 0–10) | 40 |
| gemchance | Percent chance to find a gem on battle victory (range 25–100) | 5 |
| gemmessage | Message when finding a gem | `&The Viking spies a a `%gem`&! |
| goldloss | How much less gold (%) Vikings find (range 0–10) | 15 |
| mindk | DKs needed before the race is available | 28 |
| maxdk | Maximum DKs for which the race is available | 48 |
| cost | Cost of race in Lodge points | 75 |
| dklast | After purchase, wears off after this many DKs | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Has the Viking race been bought | 0 |
| dksince | DKs since the purchase | 0 |

## Hooks
- `chooserace`, `setrace` — race option and home city.
- `newday` — defence buff.
- `battle-victory` — gem chance.
- `creatureencounter` — gold reduction.
- `pvpadjust` — defender bonus.
- `raceminedeath` — mine death chance.
- `racenames` — registers "Viking".
- `pointsdesc`, `lodge`, `dragonkill` — purchase and expiry.

## Database & files
None. Uninstall resets `accounts.race` for Vikings.

## Notes
- Three defaults sit outside their own setting ranges (`minedeathchance` 40 in 0–10, `goldloss` 15 in 0–10, `gemchance` 5 in 25–100); saving the settings page will clamp them.
- The buff lasts 100 rounds, not the whole day like most race buffs.
- Same Lodge link precedence issue as `racevamp`: players at or above `maxdk` always see the link; the purchase page re-checks.
