# McMac's

`classic-lotgd/mcmacs.php` · **Category:** Village · **Version:** 1.2.1 · **Author:** Gary Hartzell
**Requires:** stamina (EGW stamina system; not declared in getmoduleinfo)
**Source:** lotgd-archivist/logd_modules

## Summary
A joke fast-food restaurant for Gary Hartzell's sci-fi "Earth Gone Wrong" server where players buy meals for gold to restore stamina in the EGW `stamina` module. As shipped the file has a syntax error (missing brace) and will not load.

## Resurrection compatibility
**Not planned for conversion.** It is one more part of the rival item system, and it needs the library that is not included.

## What it does
- Village (tavern nav section): "McMacs".
- If the player's `fullness` (stamina module) is at or above `max_fullness`, they are too full to order. Otherwise the menu:

| Item | Gold | Stamina | Fullness |
|---|---|---|---|
| iHappyMeal (burger, chicken or fish; all the same) | 300 | +4 | +5 |
| McAppleSalad | 200 | +3 | +3 |
| iMcBreakfastBuffet | 440 | +5 | +8 |
| iSoda | 50 | +1 | +2 |
| McAppleJuice | 70 | +2 | +1 |
| McAppleMilkShake | 140 | +3 | +3 |
| McApplePie | 110 | +3 | +4 |

- Not enough gold: the clerk rolls her eyes and offers "Try again".

## Settings
None.

## Player preferences
None (uses the `stamina` and `fullness` prefs and `max_fullness` setting of `stamina`).

## Hooks
- `village` – McMacs nav.

## Database & files
None.

## Notes
- **Will not load:** `mcmacs_dohook()` is missing its closing brace (23 `{` vs 22 `}`), which is a PHP parse error. The `return $args;` is also inside the switch after `break`, so even with the brace fixed the hook would return nothing and wipe the village hook arguments; move it after the switch.
- The file starts with an empty line before `<?php`, which is sent as output.
- In the purchase steps `$user_fullness` is undefined (it is only read on the menu page), so each purchase sets fullness to the meal's value instead of adding to it; players can eat without limit across visits.
