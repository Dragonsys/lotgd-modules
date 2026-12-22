# Cotton Candy

`classic-lotgd/cottoncandy.php` · **Category:** Amusement Park · **Version:** 1.13 · **Author:** Kalazaar, tweaks by DaveS
**Requires:** amusementpark (Amusement Park Package), parkprizes (Amusement Park Package)
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
A cotton candy stall on the Refreshments street of Kalazaar's Amusement Park, plus a small random park event. Part of the Amusement Park package; useless without it.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving the cotton candy stall unconverted.

## What it does
- **Stall** (Refreshments street, link named by the `name` setting): the owner sells cotton candy for `gold` (default 100). Each purchase rolls 1–6:
  1. Sugar Rush buff, 5 rounds, defence ×1.1.
  2. Find a gem (+1 gem).
  3. Chipped tooth, lose `charm` (default 2).
  4. Stomach ache buff, 15 rounds, defence ×0.95.
  5. Knocked out, lose 2 turns (not below 0).
  6. Sugar high, +2 turns.
- After `maxvisit` purchases in a day (default 4), visiting the stall instead costs `charm` charm and 2 turns, applies a 15-round "Greed" buff (defence ×0.95) and posts a news line.
- **Park event** (event hook `amusementpark`, chance 100): the player steps in cotton candy. If they have no park ticket yet, they are pointed to the ticket booth. Otherwise 1–6: fall (hp loss message), lose `charm` charm, gain `charm` charm, a link to the stall, a free cotton candy (same 1–6 table as buying, except the sugar rush is 15 rounds at ×1.05), or a "feel great" hp gain message.
- The free event's chance drops through the day (100 → 66 → 33 → 0) as the player triggers it, and is reset to 100 at new day. `eaten` is reset every new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the stall | `%Cotton `5Candy |
| hp | Hitpoint multiplier lost/gained by the event (0.02–0.48) | 0.14 |
| charm | Charm gained/lost by the event | 2 |
| gold | Cost in gold | 100 |
| owner | Who runs the stall | Amberle |
| maxvisit | Maximum number of purchases per day | 4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| eaten | Amount eaten today | 0 |
| freecc | How many times the event has fired today | 0 |

## Hooks
- `amusementpark-street3` – stall link on the Refreshments street.
- `newday` – resets `eaten` and `freecc`, restores the event chance.
- Event hook `amusementpark` – the cotton-candy-on-the-ground event.

## Database & files
None of its own. Reads `amusementpark` settings (`parkgold`, `parkgem`) and prefs from `parkprizes` (`entered`) and `amusementpark` (`stamped`).

## Notes
- `$op==httpget('op')` in the event is a comparison, not an assignment, so `$op` is always empty and the "you're in the park" branch always runs once the player has a ticket.
- Event outcome 1 says hitpoints are lost but never subtracts them; outcome 6 adds hp to the misspelled `$sesson`, so no hp is gained either.
- The event chance is changed by calling `module_addeventhook()` at run time. Event hooks are global, so one player triggering the event lowers the chance for every player until someone's new day resets it.
- Turns can go negative in the "greedy" branch (2 turns removed with no floor).
- `name` and `owner` are declared as `int` settings but hold text.
