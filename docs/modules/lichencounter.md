# Lich Encounter

`classic-lotgd/lichencounter.php` · **Category:** Graveyard Specials · **Version:** 1.1 · **Author:** Eth
**Requires:** None
**Source:** lichencounter.zip from dragonprime-reborn.ca

## Summary
A graveyard event for dead players: a lich asks for a gem and gives a random favor in return. As written, the event never displays (see Notes).

## What it does
Intended behaviour:
- Graveyard event with weight `lichchance` (default 50), once per game day.
- If the player has no gems, the lich leaves. Otherwise the player can **Give Gem** or **Decline**.
- Giving a gem (1 in 3 each): +1 torment (grave fight) and 4–10 favor; or just +1 torment; or +1–3 permanent max HP.

## Settings
| Setting | Description | Default |
|---|---|---|
| lichchance | Chance of encountering the lich | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenlich | Run into the lich yet (today) | 0 |

## Hooks
- `newday` – resets `seenlich`.
- Event hook `graveyard` – chance `lichchance`, or 0 if already seen today.

## Database & files
None.

## Notes
- **Broken:** `runevent` does `switch($type) { case grayeyard: ... }`, which is a misspelled bare constant. On PHP 7 it becomes the string "grayeyard" and never matches "graveyard", so the event outputs nothing and no navs; on PHP 8 it is a fatal error. Fixing it needs `case "graveyard":`.
- `seenlich` is only set when a gem is given, so declining does not use up the daily encounter.
