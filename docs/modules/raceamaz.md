# Race - Amazon

`classic-lotgd/raceamaz.php` · **Category:** Races · **Version:** 1.1 · **Author:** Chris Vorndran
**Requires:** None (home-city features need `cities`; uses `racebarb`'s village if active)
**Source:** Races__raceamaz.zip from dragonprime-reborn.ca

## Summary
A female-only player race unlocked after a number of dragon kills. Amazons earn extra experience from forest fights but get less gold. It has no village of its own.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `raceamaz` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** offered only to female characters with at least `mindk` dragon kills (default 5).
- **Home city:** the Barbarian village (`racebarb` setting `villagename`) if `racebarb` is active, otherwise the capital. With `cities`, choosing the race sets the home city and moves the player there; the home city is re-checked on each forest encounter.
- **Forest fights:** creature experience is multiplied by `exp`% (default 110%) and creature gold by `gold`% (default 50%, i.e. half gold).
- **Mine:** `minedeathchance`% (default 25) chance to die in the mine, with a custom escape message.
- **Stats:** shows "Race: Amazon" under Vital Info.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance for Amazon to die in the mine (0–100) | 25 |
| mindk | Dragon kills needed before the race is available | 5 |
| exp | Extra experience percent (100–200) | 110 |
| gold | Gold percent kept from creatures, labelled "how much less gold" (1–100) | 50 |

## Player preferences
None.

## Hooks
- `chooserace` — offers the race to eligible females.
- `setrace` — race text, sets home city and location.
- `creatureencounter` — scales creature gold and experience; fixes home city.
- `charstats` — shows the race.
- `racenames` — registers "Amazon".
- `raceminedeath` — mine death chance and save message.

## Database & files
None. Uninstall updates `accounts` (location and race).

## Notes
- The `gold` setting is a multiplier, not a reduction: 50 means 50% of normal gold, 90 would mean 90%.
- Uninstall reads a `villagename` setting this module does not have, so it moves players whose location is empty rather than anyone in a real village; harmless.
- Gold/exp scaling is applied at `creatureencounter`, so only to forest creatures.
