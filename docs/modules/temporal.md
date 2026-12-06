# The Temporal Mistress

`modules/temporal.php` · **Category:** Village · **Version:** 1.2 · **Author:** RPGee.com
**Requires:** None
**Source:** temporal.zip from dragonprime-reborn.ca

## Summary
A spirit in the village (and the Shades) who occasionally grants a stored "saved day" that a player can later spend on an immediate new day.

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
