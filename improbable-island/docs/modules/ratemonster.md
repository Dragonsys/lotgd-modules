# Monster Ratings

`improbable-island/modules/ratemonster.php` · **Category:** Improbable · **Version:** 2010-02-08 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Asks players to rate the last monster they fought from 1 to 5, and gives admins a table of average ratings per creature. Players who rate 100 monsters get a one-time 1000 donator point bonus. Runs on stock core.

## What it does
- In the forest, if the player's last fight was against a database creature they have not rated yet, a "Rate a monster!" link appears.
- The rating page offers 1 (Terrible) to 5 (Awesome). The vote is added to the creature's totals and the creature is added to the player's rated list, so each player can rate each creature once. The new average is shown.
- When a player's rated list reaches 100 creatures, they get +1000 donator points (once).
- **Admin:** "View Monster Ratings" in the grotto shows every rated creature with level, id, vote count, total and average.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| info | Serialized array: rated creature ids, bonus received | array() |

Creature prefs (`prefs-creatures`):

| Preference | Description | Default |
|---|---|---|
| ratings | Number of ratings received | 0 |
| score | Sum of all ratings | 0 |

## Hooks
- `forest` – adds the rating link after a fight.
- `superuser` – adds the ratings table to the grotto.

## Database & files
Reads `creatures`; stores ratings as creature objprefs.

## Notes
- The 1000 donator point reward is generous for a stock server; adjust or remove it.
- The admin table is meant to be sorted by average but `array_reverse()`'s result is discarded, so it lists lowest-rated first.
- The grotto hook adds its link with no permission check of its own (the grotto itself is restricted by core).
- Creature id and rating arrive in the query string; forced navigation limits them to the offered links. The creature id goes into SQL unquoted on the start page.
