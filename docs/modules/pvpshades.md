# PvP in Shades

`classic-lotgd/pvpshades.php` · **Category:** Shades · **Version:** 0.1 · **Author:** The FaTMaN
**Requires:** None (needs a support file copied into core `lib/` and a new `accounts` column)
**Source:** pvpshades.zip from dragonprime-reborn.ca

## Summary
Lets dead players attack other dead, logged-out players in the Shades, fighting with soul points for favor. Rough beta code (version 0.1) with a favor formula that can hand out very large amounts and several broken settings; not recommended without fixes.

## What it does
- Adds **PvP > Look for dead warriors** to the Shades and Graveyard footers.
- The list shows dead, logged-out players with soul points left and within `leveldifference` levels (default 3), after `pvpmodifytargets` filtering. Each entry has Bio and (if the attacker has soul points) Attack links.
- Each player gets `pvps` fights per day (default 5), stored in a new `accounts.pvpshades` column and reset on new day.
- **Fight**: the attacker fights using soul points as hit points and attack/defense of `10 + (level−1)×1.5`; the defender uses its soul points and `9 + (level−1)×1.6`. Running and special skills are not allowed.
- **Win**: the attacker gains `10 × F × ln(F)` favor, where F is the victim's favor (no cap), plus `expattwon`% of the victim's experience (default 0) adjusted ±10% per level difference. The victim gets a system mail and loses `favordeflost`/`expdeflost` (default 0). News line unless another module handles it.
- **Loss**: the defender gains `10 × attacker level × ln(attacker favor)` favor and `expdefwon`% of the attacker's experience; the attacker loses `favorattlost`/`expattlost` (default 0).
- Install steps: copy `modules/pvpshades/lib/pvpshadessupport.php` into the game's `lib/` folder (the module does `require_once("lib/pvpshadessupport.php")`). Installing adds column `pvpshades INT` to `accounts`; uninstalling drops it.

## Settings
| Setting | Description | Default |
|---|---|---|
| leveldifference | Max level difference for PvP battles | 3 |
| pvps | Player fights per day | 5 |
| favorattwon | Percent of victim favor attacker gains on win | 5 |
| favorattlost | Percent of favor attacker loses on loss | 0 |
| favordefwon | Percent of attacker favor defender gains on win | 2.5 |
| favordeflost | Percent of favor defender loses on loss | 0 |
| expattwon | Percent of victim experience attacker gains on win | 0 |
| expattlost | Percent of experience attacker loses on loss | 0 |
| expdefwon | Percent of attacker experience defender gains on win | 0 |
| expdeflost | Percent of experience defender loses on loss | 0 |

## Player preferences
None (uses the `accounts.pvpshades` column instead).

## Hooks
- `footer-shades`, `footer-graveyard`: "Look for dead warriors" nav.
- `newday`: resets `accounts.pvpshades` to `pvps`.

## Database & files
Adds `accounts.pvpshades`. Support functions `setup_target`, `pvpvictory`, `pvpdefeat` in `modules/pvpshades/lib/pvpshadessupport.php` (must be copied to `lib/`).

## Notes
- **Balance bug:** `favorattwon` and `favordefwon` are never used; favor rewards come from `10 × F × ln(F)`, so killing a victim with 100 favor gives about 4,600 favor, while the victim loses nothing by default. Favor can be farmed.
- `favordeflost` and `favorattlost` are applied as fractions, not percents (`favor × setting`), so a setting of 1 wipes all favor and larger values make it negative.
- The victim's new favor and experience are written as absolute values from the snapshot taken when the fight began, overwriting any changes made since.
- The file opens with the short tag `<?`; with `short_open_tag` off it is not parsed as PHP at all.
- Install uses `DBTYPE."_query"` (`mysql_query`, removed in PHP 7; `mysqli_query` with one argument fails on PHP 8). Install and uninstall do not `return true`.
- Typo `solupoints` leaves the attacker's remaining HP blank in the victim's mail; `$clanrankcolors` is not declared global so clan tags are uncoloured.
- PvP immunity (`pvpflag`) and new-player protection are not checked.
