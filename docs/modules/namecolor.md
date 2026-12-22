# Name Colorization

`classic-lotgd/namecolor.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
A Hunter's Lodge item that lets donators add colour codes (and optionally bold/italics) to their character name for donation points.

## Resurrection compatibility
**Not planned for conversion.** I chose not to convert the name colour perk.

## What it does
Adds "Colorize Name (N points)" to the Lodge. The first change costs `initialpoints` (default 300), later ones `extrapoints` (default 25). The player enters their name with colour codes and previews it. The preview is rejected if:
- the name without codes differs from the current name (case changes are allowed);
- it is longer than 30 characters including codes;
- it uses more than `maxcolors` codes (default 10).

`` `0 ``, `` `c ``, `` `H `` and `` `w `` are stripped; `` `b `` and `` `i `` are stripped if not allowed. On confirmation, points are spent, the name is changed (title kept via `change_player_name`), a news item is posted and the `namechange` hook fires. It also lists its prices on the "points" description page. Old core `donationconfig['namechange']` flags are converted to `boughtbefore`.

## Settings
| Setting | Description | Default |
|---|---|---|
| initialpoints | Points for the first color change | 300 |
| extrapoints | Points for later color changes | 25 |
| maxcolors | How many color changes are allowed in names | 10 |
| bold | Allow bold | 1 |
| italics | Allow italics | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| boughtbefore | Has user bought a color change before | 0 |

## Hooks
- `lodge` — adds the nav with the current price.
- `pointsdesc` — describes the cost on the points page.

## Database & files
None.

## Notes
- The colour counter counts every backtick code, including bold/italic.
