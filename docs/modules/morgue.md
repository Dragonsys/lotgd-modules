# Morgue

`classic-lotgd/morgue.php` · **Category:** PQcomp · **Version:** 1.1 · **Author:** Lonny Luberts, translated and enriched by LandFloh
**Requires:** None
**Source:** morgue.zip from dragonprime-reborn.ca

## Summary
A German-language village morgue ("Leichenschauhaus") listing up to 50 currently dead players and how they died. Older corpses are "buried" with a news line. All player text is in German.

## What it does
- Adds "Leichenschauhaus" (morgue) to the market nav of the village set in `mourgeloc`.
- The page lists dead players (alive = 0) with a recorded death date, newest first, up to 50, each with a cause of death: "killed by <monster> in <location>" from a forest/other battle defeat, "killed by <player>" for PvP deaths, or "origin <location>, cause unknown".
- When more than 50 dead are listed, the extra entries are cleared and each gets a German news line that the undertaker buried them, with one of nine random jokes.
- On the player's new day the death record is cleared.

## Settings
| Setting | Description | Default |
|---|---|---|
| mourgeloc | Where the morgue stands (German label) | game village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| died | How the user died (message) | (blank) |
| killdate | Date killed | (blank) |

## Hooks
- `village` – morgue link.
- `battle-defeat` – stores the killing creature and location.
- `battle-victory` – on PvP wins, stores the cause for the victim.
- `newday` – clears the record.
- `shades`, `news-intercept` – set a death date if none is stored yet.

## Database & files
No tables; queries `accounts` joined with `module_userprefs`.

## Notes
- Dates use `date("Y-m-d h:m:s")`: 12-hour clock and month instead of minutes, so ordering by date within a day is unreliable.
- The burial query uses `LIMIT 51,...`, skipping row 51; burial only happens when someone views the morgue, and each buried player produces a news line.
- `news-intercept` sets a death date for any living player who views the news without one, but they are filtered out by `alive = 0` in the list.
- The empty `morgue__runevent()` has a double underscore and is never called.
- German umlauts in the source are mis-encoded.
