# Dispeller

`classic-lotgd/dispeller.php` · **Category:** Village · **Version:** 0.95 · **Author:** ThricebornPhoenix
**Requires:** None
**Source:** dispeller.zip from dragonprime-reborn.ca

## Summary
A village shop where Retsac the Dispeller removes any active buff from the player (good or bad) for gold or a gem, and gives a rough verdict on how helpful or harmful each buff is.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- "Retsac the Dispeller" appears in the tavern section of the village in the city set by `city`. In other villages there is a 1 in 20 chance per village view of a sign advertising him.
- The shop lists each active buff as a nav, with a price and a judgement ("amazing", "pretty good", "beneficial", "nothing special", "harmful", "rather nasty", "terrible"). The judgement is computed from the buff's fields (attack/defense/damage modifiers, regen, damage shield, lifetap, invulnerability, minions, temp stats) and remaining rounds. Race, specialty and mount buffs get special remarks instead.
- Price:
  - Buffs with rounds left: rounds × ceil(level / 3) × 13 gold; ×1.025 if the buff survives new day; free if it has `expireafterfight`.
  - Buffs with 0 or negative rounds (permanent): 1 gem.
- If the player cannot afford a gold removal, Retsac offers to reduce the buff by as many rounds as the player's gold covers.
- With no buffs, Retsac says you don't need him.

## Settings
| Setting | Description | Default |
|---|---|---|
| city | In which city should the shop appear? | Main village name |

## Player preferences
None.

## Hooks
- `village` – shop nav in the chosen city; random advert sign elsewhere.

## Database & files
None.

## Notes
- Uses `each()`, removed in PHP 8, so the shop page fails on PHP 8.
- `buff_calc()` runs `eval()` on buff fields: the rounds field always, and any other field containing `<` or `>` (after replacing `<field>` / `<module|pref>` tokens). A buff whose text field (e.g. a message) contains those characters can cause a parse error. Buff data comes from modules, not directly from players.
- The `tempstat-` case uses `case (strpos(...))`, which only matches by PHP 7 loose comparison of a string to 0; on PHP 8 temp stats are never assessed.
- Price, buff key and round count travel in the nav URLs; this relies on nav flow rather than re-checking.
- The "you've paid" text ends with a dangling "You " sentence fragment.
- Empty `download` field; mount buffs are recognised only when their schema is exactly `mounts`.
