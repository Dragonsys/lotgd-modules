# The Old Church

`classic-lotgd/oldchurch.php` · **Category:** Village · **Version:** 1.01 · **Author:** Sneakabout
**Requires:** None

## Summary
A spooky village location run by a shady priest. Players can donate gold for a combat blessing (or a curse if they are stingy), or drink a potion in a "dark ritual" for a free blessing at a cost in HP and turns.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
Adds "The Old Church" to the tavern section of the village nav in the configured village. While the `belltoll` counter is above 0, each village view in that town prints a bell-tolling message and lowers the counter by 1 (a server-wide counter, default 100).

Inside, the player can:
- **Climb to the Belfry / Examine the Font:** flavour text only.
- **Donate Gold:** enter any amount up to the gold carried.
  - At least `level × 103` gold: "Capelthwaite's Blessing" for 15 rounds, attack ×1.2 and defence ×1.1 on the first donation of the day, only ×1.05 / ×1.01 on later donations that day.
  - Less than that: a curse for 10 rounds, attack ×0.8, defence ×0.9. The gold is still taken.
  - More gold than carried, or negative: ejected, nothing taken.
- **Ask About "Other Ways" → Take the Potion:** always gives the full blessing (15 rounds, ×1.2 / ×1.1), halves current HP, costs 1 forest turn if the player has 5 or more, and increments the `ritualenergy` counter. A 1-in-100 roll shows a longer underground-ritual description (no extra effect). After the ritual the church refuses the player until new day.

`bloodgift` and `donated` reset on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| oldchurchplace | Where the old church appears | main village name |
| belltoll | Number of village views left that show the bell message | 100 |
| ritualenergy | How many people have given energy (counter) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bloodgift | Has the user performed a ritual today | 0 |
| donated | Has the user donated gold today | 0 |

## Hooks
- `changesetting` — follows a village rename.
- `newday` — resets the prefs.
- `village` — adds the nav and the bell message.

## Database & files
None.

## Notes
- Typo bug: the HP floor after the ritual writes to `$sesson` instead of `$session`, so HP is not raised to 1; a player with 1 HP ends up at 0.5 (stored as 0).
- Donations are not limited per day; only the blessing strength drops after the first.
- `ritualenergy` and `belltoll` are not read by any other module in this repo; they are flavour counters.
- The donation value is not cast to an integer before comparing and subtracting.
