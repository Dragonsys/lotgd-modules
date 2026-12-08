# Time and Weather

`improbable-island/modules/timeandweather.php` · **Category:** Time and Weather · **Version:** 2010-10-27 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Keeps a server-wide weather state (1 = clear/hot to 7 = storm) that changes every 20 real minutes, shows it in the stats panel, and darkens or adds rain graphics to the page. The weather logic works on stock core; the graphics need Improbable Island's template markers and session fields.

## What it does
- **Weather changes:** at most once per `changeevery` seconds (default 1200), on the next page view the weather code moves by a random step: -2…+1 normally (a slight trend towards sunny), 0…+2 from 1, -1…+2 from 2, -2…+1 from 6, -2…0 from 7, clamped to 1–7.
- **Time of day:** game time is split into seven zones: dawn, sunrise, morning, afternoon, sunset, dusk, night.
- **Stats panel:** adds "Current Weather" under "Game State" with a description for the time zone and weather (e.g. "Warm and Clear", "Thunderstorms", "Pitch Black Rain").
- **Page graphics:** when another module sets the global `$outdoors`, the `prerender` hook adds rain layers (`images/weather/rain1-3.png`, up to 3 sets) and tree shade (`images/weather/tree-1.gif`, `tree-2.gif`), and swaps the `sitecenter` CSS class for `sitecenter-darker`, `-darkest` or `-lighter`. This only happens for templates whose name starts with "Default" or "DragonLeather" and when `$session['noweathergraphics']` is not set.
- Other modules can call `timeandweather_getcurrent()` (returns time, zone, weather and the last change) and set the global `$override_weather`.

## Settings
| Setting | Description | Default |
|---|---|---|
| currentweather | The current weather code | 4 |
| lastweather | The previous weather code | 4 |
| lastupdate | Timestamp of the last weather change | 0 |
| changeevery | Change the weather once per this many real seconds | 1200 |

## Player preferences
None.

## Hooks
- `charstats` – shows the current weather.
- `prerender` – injects weather graphics into the page.
- `worldnav` – registered but not handled.

## Database & files
- `timeandweather/definitions.php` – a copy of the weather description table in a global `$timeandweather`; nothing includes it.
- Needs `images/weather/` graphics, `<!--weatherstart-->` / `<!--weatherend-->` markers in the template, and the extra `sitecenter-*` CSS classes. None of these are in this repository.

## Notes
- Used by timeandweather_outposts for the outpost descriptions.
- Game time exactly at 14400 seconds (start of dawn) matches no zone, leaving the zone undefined for that moment.
