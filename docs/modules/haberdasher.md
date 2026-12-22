# Deimos' Haberdashery

`classic-lotgd/haberdasher.php` · **Category:** Village · **Version:** 2.6 · **Author:** Red Yates
**Requires:** None

## Summary
A pure-luxury gold sink: players buy and upgrade a hat whose "size" grows with the gold spent, and can compare hats on a public customer list. Hats have no game effect.

## Resurrection compatibility
**Not planned for conversion.** Its hats have no effect.

## What it does
- "Deimos' Haberdashery" appears in the market section of the capital village only.
- **Buy:** enter an amount of gold; at least `lowesthat` (1000). Hat size = floor((ln(gold) − ln(1000)) / ln(1.1)) + 1, so each size costs 10% more than the last.
- **Upgrade:** add gold to the existing hat; must be at least `improvemin`% (10%) of what is already spent.
- If `spendall` is on, entering 0 spends all gold.
- **Customer List:** ranked table of everyone with a hat (size, name, sex, race), paginated by `perpage`.
- Hat size is shown in the player's bio.
- Optional DK depreciation: lose `losepercent`% of hat value on dragon kill; if what is left is at or below the base price, the hat is destroyed.

## Settings
| Setting | Description | Default |
|---|---|---|
| improvemin | Minimum percent to improve hat | 10 |
| lowesthat | Price for size 1 hat | 1000 |
| sizebase | Hat size multiplier (each size is the previous times this) | 1.1 |
| spendall | Users can spend all their gold on their hat | No |
| losepercent | Percent of hat worth lost on DK (0 = off) | 0 |
| perpage | Players shown per page in the customer list | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hatgold | Player's hat is worth | 0 |
| hatsize | Player's hat size (recalculated from worth; editing directly does nothing) | 0 |

## Hooks
- `village` — shop link in the capital.
- `biostat` — shows hat size in the bio.
- `dragonkilltext` — DK depreciation.
- `validateprefs` — recalculates hat size when an admin edits `hatgold`.

## Database & files
None (reads `module_userprefs` for the listing).

## Notes
- `op=bought` sets `hatgold` rather than adding to it; it's only offered to players without a hat, so this is fine in normal flow.
- Amounts are cast with `abs((int)...)`, so negative input is safe.
