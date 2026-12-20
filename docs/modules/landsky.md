# The Sky

`classic-lotgd/landsky.php` · **Category:** General · **Version:** 1.5 · **Author:** CortalUX, with modifications by Lonnyl
**Requires:** None
**Source:** landsky.zip from dragonprime-reborn.ca

## Summary
A decorative module that shows a small moving sky image (a window onto a wide sky picture, scrolled by game time of day) with a label such as "Morning" or "Night". It appears in the village, forest, travel screens, graveyard/shades and optionally the login page.

## What it does
- Shows a 50-pixel-wide view onto `images/landsky/sky.png`, offset according to the seconds elapsed in the current game day, with a label: Night, Morning, Noon, Afternoon or Evening.
- Dead players see `deadsky.png` with labels such as "Night of the Soul" and "Torment".
- Shown in the village description (unless the player turned off `user_showsky`, or is in the racedwarf / racespecialtyreptile cities), forest, journey, shades and graveyard. On the home page above or below the login form, depending on `showhome`.
- If `moonBlock` is on, it blocks the `moons` module in daytime and prints "It is too bright to make out the moon(s)".
- **Install step**: copy `modules/landsky/images/landsky/` (sky.png, sky_bg.png, deadsky.png, deadsky_bg.png) to the game's `images/landsky/` folder. Without `images/landsky/sky.png` nothing is displayed.

## Settings
| Setting | Description | Default |
|---|---|---|
| moonBlock | Block the Moons module during the day | 1 |
| showhome | Show the sky on home page (0 No, 1 Above Login, 2 Below Login) | (none; behaves as No) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showsky | View the sky in the village | 1 |

## Hooks
- `everyhit` – blocks `moons` in daytime.
- `village-desc`, `forest-desc`, `journey-desc`, `shades`, `graveyard-desc` – show the sky.
- `index`, `footer-home` – home page display.

## Database & files
Images in `modules/landsky/images/landsky/` (must be copied to `images/landsky/`). `modules/landsky/readme.txt` has generic install text.

## Notes
- The time labels are uneven: "Noon" is only hour 12 and "Evening" only hour 18 of the game day.
- `translate_inline($status)` result is discarded, so the labels are not translated.
