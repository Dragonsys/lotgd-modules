# Gnomish Outhouse

`modules/outhouse.php` · **Category:** Forest · **Version:** 2.0 · **Author:** John Collins
**Requires:** None

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
A joke forest location with a paid and a free toilet. Washing your hands may earn a little gold or a gem; not washing may cost gold and an embarrassing news item. Once per day.

## What it does
Adds "The Outhouse" to the forest nav. Once per day the player can choose:
- **Private Toilet** (`cost` gold, default 5; only offered if affordable), then:
  - **Wash:** `goodmusthit`% chance (default 60) to get `giveback` gold (default 3); in that case also `givegempercent`% (default 25) for a gem and `giveturnchance`% (default 0) for a forest turn.
- **Public Toilet** (free), then:
  - **Wash:** `goodmusthit`% × 1/3 chance to find `giveback` gold.
- **Leave without washing** (either toilet): if a 1–100 roll is ≥ `badmusthit` (default 50, so 51%), lose `takeback` gold (default 1) when holding at least `goldinhand` gold, and a "toilet paper stuck to foot" news item is posted.

Washing also fires the `soberup` hook (sober value 0.9), used by drunkenness modules. After the first use, further visits that day are refused with a random message. Resets on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Cost to use the private outhouse (1–20) | 5 |
| goldinhand | Gold the user must hold before they can lose money (0–10) | 1 |
| giveback | Gold given back if rewarded for washing (0–20) | 3 |
| takeback | Gold taken if punished for not washing (0–20) | 1 |
| goodmusthit | Percent of time you get money back if you wash | 60 |
| badmusthit | Percent of time you lose money if you don't wash (see note) | 50 |
| givegempercent | Percent chance of a gem if you wash (private only) | 25 |
| giveturnchance | Percent chance of a free forest fight if you wash (private only) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| usedouthouse | Used outhouse today | 0 |

## Hooks
- `forest` — adds the nav.
- `newday` — resets `usedouthouse`.

## Database & files
On install, if the old core `accounts.usedouthouse` column exists, its values are copied into module prefs and the column is dropped.

## Notes
- `badmusthit` is applied as "roll ≥ value", so it is really the chance of *not* losing money (inverted from its label).
- If `takeback` is larger than `goldinhand` gold can go negative.
- `$canpay` is never initialised when the player can't pay, and a `returnto` setting is read but not defined.
- `newbieisland` blocks this nav on the island.
