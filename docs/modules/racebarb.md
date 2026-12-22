# Race - Barbarian

`classic-lotgd/racebarb.php` · **Category:** Races · **Version:** 1.1 · **Author:** Chris Vorndran
**Requires:** None (village needs `cities`; the bar needs `drinks`)
**Source:** Races__racebarb.zip from dragonprime-reborn.ca

## Summary
A male-only race unlocked after a few dragon kills. Barbarians earn extra forest experience but less gold, and have their own village, Formenya, with its own bar. The Amazon race (`raceamaz`) shares this village.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racebarb` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** offered to male characters with at least `mindk` dragon kills (default 5). With `cities`, home city and location become the Barbarian village.
- **Forest:** creature experience × `exp`% (110) and gold × `gold`% (50).
- **Mine:** `minedeathchance`% (25) death chance, with a save message.
- **Village (with `cities`):** "City in the Sky" text, "boasts" sayline, navs "Valhalla Gates", "Grounds of Valor", "Axe and Hammer", "Nectar Fields", chat section `village-Barbarian`; travel navs, valid location/forest location, moderation.
- **The Misty Cloud:** in the village's tavern nav section, a bar run by Arthas. It lists drinks from the `drinks` module (via the `ale` hook); only drinks with the drink pref `served` set are allowed here, and the bartender texts replace Cedrik's.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance for Barbarians to die in the mine | 25 |
| mindk | Dragon kills needed before the race is available | 5 |
| villagename | Name of the Barbarian village | Formenya |
| exp | Experience percent (100–200) | 110 |
| gold | Gold percent kept from creatures, labelled "how much less gold" (1–100) | 50 |

## Player preferences
None. Drink preference (`prefs-drinks`):

| Preference | Description | Default |
|---|---|---|
| served | Is this drink served in the barbarian inn? | 0 |

## Hooks
- `chooserace`, `setrace` — male-only offer, home city.
- `creatureencounter` — scales gold and experience; fixes home city.
- `charstats`, `racenames`, `raceminedeath` — race display and mine.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — village.
- `village` — adds The Misty Cloud nav.
- `drinks-text`, `drinks-check` — rebrands the drinks bar and filters served drinks.

## Database & files
None. Uninstall/rename update `accounts` and `cities` prefs.

## Notes
- `changesetting` reacts to any module's `villagename` change (it does not check the module name), and does not escape names; renaming another race's village also runs these updates (same effect as that module's own update).
- The `gold` setting is a multiplier, not a reduction.
- No drinks are served at The Misty Cloud until an admin sets `served` on them in the drinks editor.
