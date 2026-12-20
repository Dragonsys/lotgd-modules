# Drowning Villager

`classic-lotgd/drowning.php` · **Category:** Forest Specials · **Version:** 1.2 · **Author:** Eth
**Requires:** None (optional: alignment, altcurrency)
**Source:** drowning.zip from dragonprime-reborn.ca

## Summary
A forest event where the player can rescue or ignore a drowning villager. Rescuing usually gives a small reward but can drown the player.

## What it does
- Forest event (chance `findchance`, default 100), at most once per day.
- **Save them**: a 1–100 roll below `drownchance` (default 15) drowns the player (dead, all gold lost, news entry). Otherwise the villager is saved and gives one of: +1 charm, +1 gem, +1 forest fight, or a small sack (a random alternative currency if `altcurrency` is active, else 100–300 gold). Alignment goes up by `aligngood` if the alignment module is active; news entry.
- **Refuse**: lose 1 forest fight (if any), 1-in-3 chance to lose 1 charm, alignment down by `alignbad`; news entry.
- `newday` clears the once-per-day flag.

## Settings
| Setting | Description | Default |
|---|---|---|
| findchance | Chance of encountering the villager | 100 |
| drownchance | Chance the player drowns during the rescue (0–100) | 15 |
| aligngood | Alignment points for rescuing (needs alignment) | 1 |
| alignbad | Alignment points lost for refusing (needs alignment) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| rescued | Met the villager today | 0 |

## Hooks
- `newday` – resets `rescued`.
- Event hook `forest` – chance from `drowning_test()`.

## Database & files
Reads the `altcurrency` table when that module is active. Readme in `modules/drowning/readme.txt` (drop-in install only).

## Notes
- `runevent` uses `case forest:` (unquoted constant), which throws an Error on PHP 8.
- Drowning does not set `rescued`, so a drowned player can meet the event again after resurrection the same day.
- Refusing can push charm below 0.
