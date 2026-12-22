# Race - Dragon Rider

`classic-lotgd/racedrider.php` · **Category:** Races · **Version:** 1.0 · **Author:** Rolland - based on Samurai by Harry Balzitch
**Requires:** raceelf
**Source:** Races__Race - Dragon Rider 1.00.zip from dragonprime-reborn.ca

## Summary
The original, free version of the Dragon Rider race (living in the Elf village). It has severe balance bugs: forest gold ×10 and a frequent bonus that permanently raises attack. Superseded by the donator version `racedragonr`; enable only one, and preferably not this one without fixes.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered with at least `mindk` dragon kills (0). Home city is the Elf village (capital if `raceelf` is inactive); new characters (age 0) are moved there.
- **Combat buff "Dragon Help"** (each new day, 200 rounds, PvP and training): defense +3+floor(level/5), enemies deal 40% more damage.
- **Forest victory** (level 15 or lower): `gemchance`% (10) chance of +5 gems, +100 gold, **+1 permanent attack** and +25 hitpoints.
- **Forest gold:** creature gold × (100 − `goldloss`)/10; `goldloss` is not a setting, so this is ×10.
- **PvP:** when attacked, +2+floor(level/5) defense and 20% less hitpoints.
- **Mine:** `minedeathchance`% (default 1, range 0–10), with a save message.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine (0–10) | 1 |
| gemchance | Percent chance of the victory bonus (range 20–100) | 10 |
| gemmessage | Message on the bonus | Your Dragon see's a gem! |
| mindk | Dragon kills needed | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — defense buff, fixes home city.
- `battle-victory` — gem/gold/attack/HP bonus.
- `creatureencounter` — gold ×10, fixes home city.
- `pvpadjust` — PvP defense/HP changes.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race display.

## Database & files
None. Uninstall resets Dragon Riders to unknown race.

## Notes
- **Gold bug:** uses an undefined `goldloss` setting, so forest gold is multiplied by 10.
- **Permanent attack:** the victory bonus adds +1 to the player's base attack each time (about 1 in 10 forest wins), which accumulates without limit until the next dragon kill.
- The text link in the race list points to `setrace=DragonRider` (no space), which is not a registered nav and does not match the race; only the nav-menu entry works.
- `gemchance` default (10) is below its own range minimum (20).
- Same race name as `racedragonr`.
