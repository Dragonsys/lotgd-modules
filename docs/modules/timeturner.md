# Time Turner

`classic-lotgd/timeturner.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
A Hunter's Lodge item bought with donation points that grants an extra new day. Overuse builds up "feebleness" that eventually cripples the player's combat stats for several days.

## What it does
- **Lodge**: "Buy a Time Turner (`cost` points)" (default 500). J. C. Petersen explains the risk; Yes spends the points and adds one Time Turner. Without enough points he refuses.
- **Village** (other nav section): "Use a Time Turner (N left)" while the player owns any.
- **Using one**: removes a Time Turner, adds `daysperuse` (default 3) days of feebleness, lowers the player's age by 1 and offers "Continue" to `newday.php`, giving a fresh new day. A warning is shown if feebleness is getting high.
- **Each new day**: feebleness drops by 1. If the remaining feebleness is at least `maxdays` (default 5), or the effect is already active, the "Feeble" buff is applied for the whole day: attack, defence and damage ×0.25. Between (`maxdays` − `daysperuse`) and `maxdays` a warning about aching muscles is shown instead. The effect ends when feebleness reaches 0.
- With defaults, using two Time Turners in a short time (6 days of feebleness) triggers the Feeble buff and it lasts until feebleness runs out.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Cost in donation points | 500 |
| maxdays | Days of feebleness after which effects show (3–20) | 5 |
| daysperuse | Days of feebleness gained per use (3–20) | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| count | Time Turners the player has | 0 |
| feeble | Days of feebleness accumulated | 0 |
| affected | Is the feeble buff in effect? | 0 |

## Hooks
- `pointsdesc` – lodge points description.
- `lodge` – purchase nav.
- `village` – use nav.
- `newday` – feebleness countdown and buff.

## Database & files
None. Uses are logged with `debuglog`.

## Notes
- The "Yes" purchase step does not look at donation points again and trusts the nav link that led there.
- The "use" op calls `page_header()` a second time (harmless).
- The Feeble buff has no `schema`, and its name is not translated.
