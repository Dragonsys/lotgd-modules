# Holiday - Christmas

`classic-lotgd/holiday_xmas.php` · **Category:** Holiday Texts · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None

## Summary
During a date window (default December 15–25), re-themes game text for Christmas: the forest becomes the Winter Wonderland, the dragon the Abominable Snowman, and so on. Players can opt out.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
Replacements include: ale → egg nog, hi/hello → Ho Ho Ho, Forest → Winter Wonderland, (Green) Dragon → Abominable Snowman, Hall o' Fame → Santa's List, MightyE → FrostE, Bluspring → Rudolph, Bank → Scrooge's House, inn → Igloo, garden → Ice Rink, Merick → Santa, bounty → Naughty Points, dead → coal recipient(s), Village and the capital's name → North Pole, Farmboy/Farmgirl → Snowman/Snowgirl, Pony/Stallion/Gelding → reindeer, "thick mold" → "heavy snowfall".

## Settings
| Setting | Description | Default |
|---|---|---|
| start | Activation start date (mm-dd) | 12-15 |
| end | Activation end date (mm-dd) | 12-25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_ignore | Ignore Christmas Holiday text | No |

## Hooks
- `holiday` — munges `$args['text']` inside the date window.

## Database & files
None.

## Notes
- Uses `split()`, removed in PHP 7; it will fatal on modern PHP when it runs.
- The date check compares month and day separately, so a window that crosses a month boundary (e.g. 11-28 to 12-05) never matches.
- The capital's name is inserted into a regex unescaped; a village name with regex characters could break the replacement.
- Broad case-insensitive replacements (e.g. "Bank", "Village") also hit link text and other words containing them.
