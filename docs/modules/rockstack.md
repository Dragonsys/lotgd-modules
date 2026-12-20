# Akatsuchi's Rock Stacking

`classic-lotgd/rockstack.php` · **Category:** Village · **Version:** 1.0 · **Author:** Kurt Mills
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A small push-your-luck village game: pay gold to stack rocks, one at a time, and try to beat the server's record height. A remake of the snowman-building module with a Naruto (Iwagakure) theme.

## What it does
- A "Rock Stacking" link appears in the market section of the village set in `rockstackloc` (default Iwagakure).
- The page shows the current record height and the record holder.
- Players with tries left (`perday`, default 1) and at least `cost` gold (default 50) can pay to start a stack. Each further rock has a 50% chance to hold; when it holds, the player can stop or keep going.
- **Collapse**: the stack falls and the attempt ends. 1 in 10 chance a rock hits the player's toe for 10% of current hitpoints.
- **Stop and beat the record**: +1 gem, and the player becomes the new record holder.
- **Stop without a record**: random reward – 3× cost in gold (1 in 5), the fee back (1 in 5), nothing (2 in 5), or a 10-round "Pride" buff with +2% attack and defence (1 in 5).
- Tries reset at each new day. If the village is renamed via the `villagename` setting change, the location follows.

## Settings
| Setting | Description | Default |
|---|---|---|
| perday | Tries at building per day | 1 |
| cost | How much to stack (gold) | 50 |
| rockstackloc | Village the rock stack is in | Iwagakure |
| winner | Who has the highest stack (account id) | 0 |
| height | How high is the tallest stack | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tries | Times built today | 0 |

## Hooks
- `village` – adds the nav in the configured village.
- `newday` – resets `tries`.
- `changesetting` – follows a renamed village.

## Database & files
Reads `accounts` for the record holder's name. No tables of its own.

## Notes
- The record holder's name is fetched with `db_query_cached(..., "snowmanwinner")` and the cache is never invalidated, so the sign can show a stale name; the cache key is also shared with any snowman module using the same name.
- `elseif($op='stop')` is an assignment, so any unknown op falls into the stop branch; harmless given forced navigation.
- Debug log text still says "build a snowman".
- Stack height comes from the nav link (`height=`), which the forced-navigation check protects.
