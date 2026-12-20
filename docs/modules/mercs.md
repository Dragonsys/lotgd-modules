# Mercenaries

`classic-lotgd/mercs.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Talisman
**Requires:** None

## Summary
A random event where the player can hire a mercenary for gems; the mercenary is a temporary combat buff.

## What it does
Appears as a forest special event (chance 100) when the `cities` module is not active, or as a travel event (chance 100) when it is. The player sees a wagon of mercenaries and may hire one for `cost` gems (default 1), up to `dailyuses` times per day (default 2, 0 = unlimited). Over the limit, the mercenaries ignore the player.

On hire, one of seven mercenaries is picked at random (1 in 7 each) and applied as buff `mercbuff` lasting a random 5–15 rounds (adjusted per merc):

| Mercenary | Rounds | Attack | Defence |
|---|---|---|---|
| Paladin | 5–15 | 1.5 | 1.2 |
| Blind Troll | 5–15 | 1.0 | 1.2 |
| Drunk Dwarf | 3–13 | 0.8 | 0.8 (a penalty) |
| Ranger | 5–15 | 1.4 | 1.3 |
| Elf Archer | 5–15 | 1.4 | 1.0 |
| Knight | 8–18 | 1.5 | 1.5 |
| Pikeman | 5–15 | 1.1 | 1.3 |

Hiring again replaces the current mercenary buff. If the player agrees but lacks the gems, they lose 9% of current HP (never below 1). The daily count resets on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Number of gems charged | 1 |
| dailyuses | How many can be bought in a day (0 = unlimited) | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gotmerc | Mercs hired today | 0 |

## Hooks
- `newday` — resets `gotmerc`.
- Event hook `forest` — chance 100 if `cities` is inactive, else 0.
- Event hook `travel` — chance 100 if `cities` is active, else 0.

## Database & files
None.

## Notes
- Hire is logged with `debuglog`.
