# Village Dragon Killers

`classic-lotgd/villagedkers.php` · **Category:** Cities · **Version:** 20070207 · **Author:** Sixf00t4
**Requires:** cities 1.0, cityprefs 20051113
**Source:** villagedkers0.zip from dragonprime-reborn.ca

## Summary
Shows each village's most recent dragon killer in its village description: "The local villagers are busy erecting a statue to the latest dragon killer of their community".

## What it does
- When a player kills the dragon, their name is stored as `latestdker` for their home city (from the cities module's `homecity` pref).
- In each village's description, if that city has a stored name, the statue line is shown with it.

## Settings
None.

## Player preferences
None. Per city (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| latestdker | Most recent dragon killer | (empty) |

## Hooks
- `dragonkill`: stores the player's name for their home city.
- `village-desc`: prints the statue line.

## Database & files
None. Includes `modules/cityprefs/lib.php` at file level.

## Notes
- The stored value is the player's full name at the time, including title; it is not updated if the name changes later.
