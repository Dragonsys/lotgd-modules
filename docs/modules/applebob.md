# Sichae's Apple Bobbing

`classic-lotgd/applebob.php` · **Category:** Village · **Version:** 4.1 · **Author:** Chris Vorndran & Shannon Brown
**Requires:** None

## Summary
A small village market stand where players pay gold to bob for apples, with a chance of a small defence buff, a small defence penalty, or a minor heal.

## What it does
- Adds "Sichae's Apple Bobbing" under the market nav in the village chosen by `applebobloc` (defaults to the capital).
- Each try costs `cost` gold (default 2). A player can try up to `eatallowed` times per day (default 3); the count resets on new day.
- Outcome of each try:
  - 10%: blue apple – buff "Blue Apple Mystique", defence x1.03 for 20 rounds.
  - 22.5%: poisoned apple – buff "Poison Apple", defence x0.97 for 20 rounds, and the player cannot bob again today.
  - 67.5%: ordinary red/green/yellow apple – hitpoints x1.05 if current HP is at most 110% of max.
- Both buffs use the same buff slot (`sichae`), so a later result replaces an earlier one.

## Settings
| Setting | Description | Default |
|---|---|---|
| eatallowed | How many apples the player may eat per day | 3 |
| cost | Gold per try | 2 |
| applebobloc | Village where the stand appears | game's village name (capital) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| eattoday | Apples eaten today | 0 |

## Hooks
- `changesetting` – follows the capital if the village is renamed.
- `newday` – resets `eattoday`.
- `village` – adds the stand link in the configured village.

## Database & files
None.

## Notes
- The heal multiplies HP by 1.05 without rounding and can push HP slightly above max (up to about 115%).
- The "Leave" links go straight to `village.php`, not through `villagenav()`.
