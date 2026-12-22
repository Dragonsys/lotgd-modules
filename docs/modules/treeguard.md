# Tree Guard

`classic-lotgd/treeguard.php` · **Category:** Village · **Version:** 5.2 · **Author:** DaveS
**Requires:** lumberyard 5.0 (The Lumberyard by DaveS), orchard 5.0 (Orchard XL)
**Source:** treeguard.zip from dragonprime-reborn.ca

## Summary
An add-on to the Orchard XL and Lumberyard modules that lets players protect their orchard fruit tree from being chopped down by lumberjacks, by building a fence and/or hiring a guard. Both wear out after a set number of days.

## Resurrection compatibility
**Not planned for conversion.** Needs the unconverted orchard and lumberyard.

## What it does
- In the orchard (Orchard XL version setting 1, player owns a tree) a **Fruit Tree Protection** link leads to Elendir.
- **Fence** (if `makefence`): paid in instalments of gold (`fencegold`, 300), Lumberyard wood squares (`fencewood`, 4) and forest fights (`fenceturn`, 3). When all three are paid the player confirms it and the fence lasts `fencetime` days (100). The text says a fence makes the tree about 2 times less likely to be cut.
- **Guard** (if `treeguard`): one payment of `guardgold` (1000) for `guardtime` days (30); about 5 times less likely. Both can be active at once.
- Each new day the remaining days count down; when one runs out the player gets a system mail from Elendir.
- The protection effect itself is applied in the Lumberyard module (`lumberyard/lumberyard_phase1.php` reads this module's prefs).
- Staff with Edit Users see a "Tree Guard" link in the Allprefs Editor to edit a player's values.

## Settings
| Setting | Description | Default |
|---|---|---|
| makefence | Allow players to build a fence | 1 |
| fencegold | Fence cost in gold | 300 |
| fencewood | Wood squares needed for the fence (Lumberyard) | 4 |
| fenceturn | Turns needed to make the fence | 3 |
| fencetime | New days the fence lasts | 100 |
| treeguard | Allow players to hire a guard | 1 |
| guardgold | Cost to hire a guard | 1000 |
| guardtime | New days the guard works | 30 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized array: `fgold`, `fwood`, `fturn` (fence payments so far), `ftime` (fence days left), `tguard` (guard days left) | (empty) |

## Hooks
- `newday` – counts down fence and guard, sends expiry mails.
- `orchard-hollowtree` – Fruit Tree Protection link in the orchard.
- `allprefs`, `allprefnavs` – links for the Allprefs Editor.

## Database & files
No tables. Hook code in `modules/treeguard/dohook/` (`allprefnavs.php`, `allprefs.php`, `newday.php`, `orchard-hollowtree.php`), page code in `modules/treeguard/treeguard.php`, `modules/treeguard/readme.txt` (includes the upgrade steps that use `treeguardconvert`). Writes the `lumberyard` `allprefs` (wood squares).

## Notes
- **Bug:** paying gold toward the fence deducts the amount twice (`$session['user']['gold']-=$gold` appears twice in `payoffgold`), so players lose double the gold credited.
- **Bug:** every time staff open the allprefs editor for a player, `tguard` is reset to 0 (the code tests a non-existent `fguard` key), cancelling an active guard.
- The editor (`op=superuser`) does not test superuser rights itself. Its only protection is that the nav link is shown to staff alone.
- POSTed amounts are not cast to integers, so fractional payments are accepted; negatives are clamped to 0.
- Expiry happens when the counter reaches 1, so protection lasts one day less than the setting.
