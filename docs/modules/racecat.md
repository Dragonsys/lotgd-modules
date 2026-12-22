# Race - Felyne

`classic-lotgd/racecat.php` · **Category:** Races · **Version:** 1.0 · **Author:** Shannon Brown (concept by JC Petersen)
**Requires:** `racehuman` must be installed (install refuses otherwise)

## Summary
A cat-people player race that lives in the human city. Felynes get extra defence and are meant to find more gems, but find less gold and take slightly more damage.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- Offered on the race choice screen to players with at least `mindk` dragon kills (default 0). Home city is the `racehuman` village (or the main village without it); with `cities` active, new characters start there and are recorded as that city's newest player.
- **Combat buff "Cat-like Reflexes"** (every new day, permanent, also in PvP and training): defence increased by roughly 1 + floor(level/5) points; enemies deal ×1.05 damage.
- **Gold:** creature gold reduced by `goldloss`% (default 15%).
- **Gems:** intended extra gem chance in forest fights below level 15 (see Notes).
- **Mine:** `minedeathchance`% (default 40) chance to die in the mine (with the race save message otherwise).
- When attacked in PvP or viewed through `adjuststats` (e.g. Dark Horse), Felynes get +2+floor(level/5) defence and −5% max HP.
- On uninstall all Felynes are reset to "unknown" race and must choose again.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Felynes to die in the mine | 40 |
| gemchance | Percent chance for Felynes to find a gem on battle victory | 5 |
| gemmessage | Message to display when finding a gem | `&Your Felyne senses tingle, and you notice a `%gem`&! |
| goldloss | How much less gold (percent) Felynes find | 15 |
| mindk | DKs needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race selection and home city.
- `newday` — applies the racial buff, fixes home city.
- `creatureencounter` — reduces creature gold.
- `alter-gemchance` — changes the forest gem chance.
- `raceminedeath` — mine death chance and message.
- `pvpadjust`, `adjuststats` — defence/HP changes when others look at or attack a Felyne.
- `racenames` — registers "Felyne".
- `charstats` — handler exists but the hook is commented out in install.

## Database & files
None. Uninstall updates `accounts.race`.

## Notes
- Gem bug: the code sets `chance = round(chance × (1 − gemchance))` with `gemchance` as a whole percent (5), giving −4× the core value, so the gem bonus does not work as described. `gemmessage` is never used.
- `badguydmgmod` 1.05 makes enemies hit Felynes 5% harder; this is a drawback, though the setrace text only mentions the defence bonus.
