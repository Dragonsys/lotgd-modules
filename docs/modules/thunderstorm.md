# Thunder Storm

`classic-lotgd/thunderstorm.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Robert
**Requires:** None
**Source:** thunderstorm_v1.1.zip from dragonprime-reborn.ca

## Summary
A forest event where the player is caught in a storm and may catch a cold or the flu, costing forest fights on the following days.

## What it does
- Forest special event (weight 100). Roll 1–6:
  - 1 or 6: soaked but nothing happens.
  - 2 or 4: catches a cold for `colddays` days (default 2).
  - 3 or 5: catches the flu for `fludays` days (default 4).
- Each new day while ill: a cold costs `minloss` forest fights (default 1), the flu costs `maxloss` (default 3). Both can apply at once.
- Repeated storms add to the remaining days.

## Settings
| Setting | Description | Default |
|---|---|---|
| minloss | Turns lost per day with a cold | 1 |
| maxloss | Turns lost per day with the flu | 3 |
| colddays | How many days a cold lasts | 2 |
| fludays | How many days a flu lasts | 4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hascold | Has a cold (used as a counter) | 0 |
| cdaysleft | Days of cold left | 0 |
| hasflu | Has the flu (used as a counter) | 0 |
| fdaysleft | Days of flu left | 0 |

## Hooks
- `newday` – applies turn loss and counts down.
- Event hook `forest` – the storm, chance 100.

## Database & files
None.

## Notes
- Turns can go negative; there is no floor.
- `hascold`/`hasflu` are counted alongside the days-left prefs but never used for anything.
- Unrelated to the `theflu` module, which has its own `hasflu` pref.
