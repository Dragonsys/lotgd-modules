# Forest Spook

`classic-lotgd/forestspook.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Eth
**Requires:** None
**Source:** forestspook.zip from dragonprime-reborn.ca

## Summary
A light-hearted forest event: a ghost approaches and the player can yell "Boo!" at it or run away. Mostly flavour; the worst outcome is losing a forest fight or being "slimed" in the news.

## What it does
- Forest event with chance `spookchance` (default 50), once per game day.
- **Run Away!**: nothing happens.
- **Yell Boo!** (1–15 roll):
  - 1–9: the ghost floats off, ignores the player, or laughs; nothing happens.
  - 10–12: the ghost yells back; the player flees and loses one forest fight (if any left).
  - 13–15: the ghost floats through the player; a news line says they were slimed.

## Settings
| Setting | Description | Default |
|---|---|---|
| spookchance | Chance of encountering the spook (0–100, steps of 5) | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenspook | Seen the spook today | 0 |

## Hooks
- Event hook `forest` (chance from `forestspook_test()`).
- `newday`: resets `seenspook`.

## Database & files
None.

## Notes
- `case forest:` uses a bare constant; on PHP 8 this is a fatal "undefined constant" error.
- The newday reset checks a setting `spookencounter` that does not exist; it reads as empty, so the reset always happens.
- `seenspook` is only set after the player picks an option, so leaving the page at the first screen does not use up the day's encounter.
