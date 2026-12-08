# Time and Weather: Outposts

`improbable-island/modules/timeandweather_outposts.php` · **Category:** Time and Weather · **Version:** 2011-03-31 · **Author:** Dan Hall / Emily Hall, ImprobableIsland.com
**Requires:** None declared (needs timeandweather)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Replaces the village clock line with a description of the current time of day and weather, written separately for each of Improbable Island's eight outposts. It only works for those outpost names and needs the timeandweather module.

## What it does
- On the village page, gets the time zone (7 zones) and weather (7 codes) from timeandweather and sets `$args['clock']` to one of 49 descriptions for the player's outpost: NewHome, Kittania, New Pittsburgh, Squat Hole, Pleasantville, AceHigh, Cyber City 404, Improbable Central.
- Some clear-weather texts mention that the ground is still damp when the weather has just improved.
- Marks the page as outdoors (for the rain/darkness graphics of timeandweather); Kittania is also marked shady.
- For Kittania the text goes into the first village description paragraph instead and the clock line is removed.

## Settings
None.

## Player preferences
None.

## Hooks
- `villagetext` (priority 100) – sets the weather description.

## Database & files
None. Includes `modules/timeandweather.php`.

## Notes
- Other village names get no text (the switch has no default).
- Almost all of the 1,680 lines are description strings.
