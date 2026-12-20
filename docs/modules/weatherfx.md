# WeatherFX

`classic-lotgd/weatherfx.php` · **Category:** General · **Version:** v0.9.2 · **Author:** Derek
**Requires:** weather 2.5
**Source:** weatherfx0.zip from dragonprime-reborn.ca

## Summary
Cosmetic add-on to Talisman's weather module: shows animated rain, snow or falling soot on the village, gardens and shades pages when the current weather matches.

## What it does
- On the village, gardens and shades pages it compares the weather module's current weather text (`weather`, `microwx` for the micro-climate city, or `shadeswx` in the shades) with this module's `raintext`, `snowtext` and `shadestext` settings, and on a match includes `modules/js/rain.js`, `snow.js` or `soot.js`.
- Players can turn the effect off with the `user_display` preference.
- **Files**: the code loads its scripts from `modules/js/`; `rain.js`, `snow.js` and `soot.js` are in place there in this repo.

## Settings
| Setting | Description | Default |
|---|---|---|
| raintext | Weather text that triggers rain | rainy |
| snowtext | Weather text that triggers snow | snowy |
| shadestext | Weather text that triggers falling soot | `Qraining fire and brimstone |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_display | Display weather effects in the village, gardens and shades | 1 |

## Hooks
- `village`, `gardens`, `shades`: add the matching effect script.

## Database & files
No tables. JavaScript: `modules/js/rain.js`, `snow.js`, `soot.js`.

## Notes
- `$session` is not declared global in the hook, so the micro-climate location check never matches and the village always uses the main `weather` value.
- The comparison is an exact string match against the weather module's text; if that module's wording differs, adjust the settings.
