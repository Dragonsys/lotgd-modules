# The Temporal Mistress

`classic-lotgd/temporal.php` · **Category:** Village · **Version:** 1.2 · **Author:** RPGee.com
**Requires:** None
**Source:** temporal.zip from dragonprime-reborn.ca

## Summary
A spirit in the village (and the Shades) who occasionally grants a stored "saved day" that a player can later spend on an immediate new day.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, and not planned for conversion for that reason. The module stores "saved days" that a player spends on an extra new day right away, but the core allows only one new day per game day. "Use Services" sends the player to plain `newday.php` (`temporal.php:138`), and the core refuses it: `resurrection_newday_eligible()` in `lib/newday_daily.php` (lines 126-131) returns false once `lastnewday` is today, and line 171 throws "Daily state changed." Banked new days are the whole point of the module. Using a saved day in the Shades as a free resurrection would also get around the 100-favor Ramius path (`src/Game/RamiusState.php:57`, `lib/ramius_resurrection.php:105-110`). Those core paths are in the Resurrection v1.1.0 source.

## What it does
- "The Temporal Mistress" in the market section of every village (or only `temploc` if `allvill` is off), and in the Shades.
- Visiting once per game day:
  - first ever visit: +1 saved day;
  - later visits: chance (`chance` - DKs x `dkdec`) in 1000 (default 15%) of +1 saved day, up to `maxdays`.
- **Use Services**: spends one saved day and sends the player to `newday.php`, i.e. a full new day (turns, healing, and resurrection if dead).

## Settings
| Setting | Description | Default |
|---|---|---|
| chance | Chance in 1000 of obtaining a new day | 150 |
| dkdec | Decrease chance by X per dragon kill | 1 |
| maxdays | Maximum saved new days | 3 |
| allvill | Appears in all villages? | 1 |
| temploc | Location if not in all villages | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| new | Ever visited? | 0 |
| used | Used today? | 0 |
| saved | Days saved | 0 |

## Hooks
- `village` – nav.
- `shades` – nav for dead players.
- `newday-runonce` – resets `used` for all players with one UPDATE.
- `changesetting` – follows a village rename.

## Database & files
No tables; updates `module_userprefs` directly on the daily reset.

## Notes
- Using a saved day from the Shades works as a free resurrection.
- The setting strings contain spaces after the commas (e.g. `, range,0,1000,10|150`) and a line break inside `temploc`; the settings editor may not parse these types correctly.
