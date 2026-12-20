# Weather

`classic-lotgd/weather.php` · **Category:** General · **Version:** 2.5 · **Author:** Talisman
**Requires:** None

## Summary
Picks a random weather description each game day and shows it in the villages, gardens, Shades and login page. One village can have its own climate. Flavor only.

## What it does
- Once per game day, picks one of 8 normal weathers, one of 8 "unique climate" weathers and one of 8 Shades conditions (equal odds each).
- Shows the normal weather on the player's new-day page, in the village, in the gardens and on the home page.
- If `enablemicro` is on, the village set in `microloc` shows the unique-climate weather instead (default: snowy conditions).
- Shades show the Shades condition (e.g. "raining fire and brimstone").
- Each time Shades rolls condition 5 ("frozen over"), `counter` goes up; the new-day page is meant to announce an extra torment in that case.

## Settings
| Setting | Description | Default |
|---|---|---|
| wxreport | Village weather message (`%s` = weather) | Today's weather is expected to be %s. |
| weather | Current weather | sunny |
| weather1-8 | Weather conditions 1-8 | overcast and cool with sunny periods; warm and sunny; rainy; foggy; cool with blue skies; hot and sunny; high winds with scattered showers; thundershowers |
| enablemicro | Enable unique climate location | No |
| microloc | Unique climate location | the capital (`villagename`) |
| microwxreport | Unique climate weather message | The weather elf is predicting %s today. |
| microwx | Current unique weather | snow flurries |
| microwx1-8 | Custom weather 1-8 | snow flurries; clear and cold; snow blizzards; frost; soft falling snow; great skiing weather; a possibility of snow; fog and frost |
| enableshades | Enable Shades climate conditions | Yes |
| shadeswxreport | Shades weather message | The atmosphere in Shades is currently %s. |
| shadeswx | Current Shades weather | raining fire and brimstone |
| shadeswx1-8 | Shades conditions 1-8 (5 is view only: "frozen over") | various |
| counter | "Hell has frozen over" counter | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gotfight | Received extra torment today (stores the counter value seen) | 0 |

## Hooks
- `newday-runonce`: rolls the day's weather.
- `newday`: shows the weather to the player.
- `village`: shows normal or unique-climate weather.
- `gardens`: shows normal weather.
- `shades`: shows Shades weather.
- `index`: shows normal weather on the home page.

## Database & files
None.

## Notes
- The "frozen over" check compares against `` `#frozen over. `` (with a period) while the stored value has no period, so the announcement never shows. Even if it did, no extra torment (grave fight) is actually granted; only the message and `gotfight` pref.
- `enableshades` is never checked; Shades weather is always shown.
- `weather_test()` reads an undeclared setting `specwx` and is never called (dead code).
- The unique-climate weather is not shown on the new-day page, only in its village.
