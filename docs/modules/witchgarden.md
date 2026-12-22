# Witches Garden

`classic-lotgd/witchgarden.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Kalazaar
**Requires:** arena 1.3
**Source:** arena.zip from dragonprime-reborn.ca

## Summary
A forest special from Kalazaar's arena package where players collect potion ingredients (monkhood, basilisk venom, hemlock, mandrake, obsidian dragon scale) from a witch's walled garden, either by asking politely or by stealing. Ingredients are shown in the character stats.

## What it does
- Forest event (chance 100). The player finds a walled cottage and can **Climb the wall**, **Search for a Gate** or return to the forest.
  - Climbing: 50% get in, 50% slide back down (try again, look for a gate, or give up).
  - Searching (1–3): a gap in the wall (+1 clanforge fortune), an ivy gate, or a broken wall (-1 fortune). "Keep searching" leads to a gate after falling in poison ivy (-1 fortune).
- Inside, the player chooses:
  - **Steal some herbs and run**: gain two of monkhood, mandrake and hemlock (random pair). Escape roll 1–5: 1 the witch curses you (-1 fortune); 2–3 a close escape (+1 fortune); 4 knocked out, **all** ingredients lost and 5 forest turns lost (or all if fewer than 5); 5 clean getaway.
  - **Knock and ask**: gain two herbs the same way; 1 in 4 the witch adds 1–5 obsidian dragon scales; 1 in 15 the player also finds a basilisk venom.
- **Character stats**: an "Ingredients" section lists non-zero counts, unless the player turns `user_showstats` off.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showstats | Show ingredients in the stats | 1 |
| monkhood | Monkhood count | (empty) |
| venom | Basilisk venom count | (empty) |
| hemlock | Hemlock count | (empty) |
| mandrake | Mandrake count | (empty) |
| scale | Obsidian dragon scale count | (empty) |

## Hooks
- `charstats`: ingredient display.
- Event hook `forest`: chance 100.

## Database & files
None. Adjusts the `clanforge` module's `fortune` pref.

## Notes
- The event function calls `page_header()` inside the forest event and ends with `page_footer;` without parentheses: an undefined-constant statement that is a fatal Error on PHP 8.
- There is no daily limit; "Knock and ask" is risk-free and always gives two ingredients, so ingredients are easy to farm.
- `obsidian dragon scale` is stored under the pref name `scale` only in the "ask" bonus; `$i5` is just the display name.
- `case 1:` is duplicated in the "ask" switch (harmless).
