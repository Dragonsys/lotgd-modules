# City Weather

`classic-lotgd/city_weather.php` · **Category:** Cities · **Version:** 3.0.1 · **Author:** Talisman, modified by MarcTheSlayer
**Requires:** cityprefs 20070417
**Source:** Cities__city_weather_v3.0.1.zip from dragonprime-reborn.ca

## Summary
A daily weather report for the realm, the Shades and (optionally) each individual city. A cosmetic module.

## What it does
- **Once per game day** (`newday-runonce`): picks one of 8 default weather conditions, one of 8 Shades conditions, and for every city with a non-zero `chance`, one of that city's 8 custom conditions.
- **Player new day**: "From the ache in your battle weary bones, you know today's weather will be ...", plus "with a chance of <city weather>" if the player's current city has custom weather.
- **Village**: shows the city's own weather message with probability `chance`% (rolled on every village page view), otherwise the default realm weather message.
- **Gardens** and the **login page** (`index`): the default weather message.
- **Shades**: the Shades weather message.
- Per-city settings are edited through the cityprefs module's editor (Editors in the grotto).

## Settings
| Setting | Description | Default |
|---|---|---|
| wxreport | Default weather message (`%s` = weather) | Today's weather is expected to be %s in most parts of the Realm. |
| weather | Current default weather | sunny |
| weather1–weather8 | Default weather conditions | overcast and cool, with sunny periods / warm and sunny / rainy / foggy / cool with blue skies / hot and sunny / high winds with scattered showers / thundershowers |
| shadeswxreport | Shades weather message | The atmosphere in Shades is currently %s. |
| shadeswx | Current Shades weather | raining fire and brimstone |
| shadeswx1–shadeswx8 | Shades conditions | a thick, bitter fog / raining fire and brimstone / dark, dank and depressingly dismal / suffering from acidic rainfall / frozen over / prone to cyclonic dust devils / oppressively hot and uncomfortably muggy / blowing winds of hellfire |

## Player preferences
None.

City preferences (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| chance | Chance (%) the city's own weather is shown instead of the default (0 = off) | 50 |
| wxreport | City weather message | The weather elf is predicting %s today. |
| wx | Current city weather | snow flurries |
| wx1–wx8 | Custom city conditions | snow flurries / clear and cold / snow blizzards / frost / soft falling snow / some great skiing weather / a possibility of snow / fog and frost |

## Hooks
- `newday-runonce`: rolls today's weather.
- `newday`: forecast message to the player.
- `village`, `gardens`, `shades`, `index`: weather display.

## Database & files
Settings and module objprefs only. Includes `modules/cityprefs/lib.php` to map the player's location to a city id.

## Notes
- The per-city defaults are all winter weather, and `chance` defaults to 50, so every city gets snow half the time until edited.
- The village roll happens on every page view, so the weather can flip between the city and default text when the page is reloaded.
- With City Creator installed, its replacement cityprefs `lib.php` routes the city lookup to the `cities` table.
