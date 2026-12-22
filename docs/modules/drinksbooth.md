# Drinks Booth

`classic-lotgd/drinksbooth.php` · **Category:** Amusement Park · **Version:** 1.13 · **Author:** Kalazaar, tweaks by Vanessa and DaveS
**Requires:** amusementpark (Amusement Park by Kalazaar), parkprizes (Park Prizes by Kalazaar)
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
A flavour drinks stand in the Amusement Park's Refreshments street, plus a random "free drink" park event. Buying a drink only costs gold; the free-drink event has small random effects.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the drinks booth.

## What it does
- **Drinks Booth** nav on park street 3. The player can buy one drink a day (soda, coco, lemonade or coffee) for `gold` (default 15). The drink is text only.
- **Park event** (chance 100, then 66, 33 and 0 after the player's 1st, 2nd and 3rd free drink that day). If the player has no park ticket they are pointed to the ticket booth. Otherwise the owner offers a free drink, rolling 1–4:
  1. Declined; hit with a Skittle (text says hitpoints are lost, but none are subtracted).
  2. Politely declined: + `charm` (default 2).
  3. Accepted, feel ill: -2 forest fights, or if 1 or fewer turns, lose `hp` × hitpoints (default 14%).
  4. Accepted, feel great: text says hitpoints are gained.
- `newday` clears the daily flags and re-enables the event.

## Settings
| Setting | Description | Default |
|---|---|---|
| gold | Gold cost per drink | 15 |
| hp | Hitpoint multiplier lost/gained (0.02–0.48) | 0.14 |
| charm | Charm gained/lost by this event | 2 |
| owner | Who runs the Drinks Booth (male) | Hector |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| drinksbooth | Has the user had a drink today? | 0 |
| freedrink | Free drinks had today | 0 |

## Hooks
- `amusementpark-street3` – Drinks Booth nav.
- `newday` – resets prefs, restores event chance.
- Event hook `amusementpark` – chance 100 (changed at runtime).

## Database & files
None.

## Notes
- Outcome 4 adds hitpoints to a misspelled `$sesson` variable, so no hitpoints are gained; outcome 1 never subtracts the hitpoints it reports.
- `runevent` has `$op==httpget('op')` (comparison instead of assignment); it works only because the undefined `$op` compares equal to "".
- The event chance is changed with `module_addeventhook()`, which is server-wide: one player's free drinks lower or disable the event for everyone until that player's new day.
