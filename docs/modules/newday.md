# Allow Newday Purchasing

`classic-lotgd/newday.php` · **Category:** Village · **Version:** 1.0.2 · **Author:** kickme, coding correction by BansheeElhayn, idea by Iscariot
**Requires:** None
**Source:** newday.zip from dragonprime-reborn.ca

## Summary
A "Newday machine" in the village market that sells an immediate new day for gold. Players who cannot afford it lose all gold and gems.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Sells an immediate extra new day; core allows one new day per game day. Details: Run page takes gold and links to `newday.php` (`newday.php:67`). Core `lib/newday_daily.php:126-131` `resurrection_newday_eligible()` uses the `lastnewday` marker; `newday.php` then only says "Your normal New Day is already complete for this game day" (`lib/newday_daily.php:193-199`). (File paths are in the Resurrection v1.1.0 source.)

## What it does
- Village market nav "Newday machine (N gold)", shown to players whose `allow` pref is on.
- Price: with 0 DKs, 500 + level x 100; otherwise `cost` x DKs + level x 100; never below `cost`.
- With enough gold: pays and goes to `newday.php` for a full new day. There is no daily limit.
- Without enough gold: gassed and robbed, all gold and gems lost, HP halved.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Base cost of machine | 1000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allow | Allow user to purchase newdays? | 1 |

## Hooks
- `village`: market nav link.

## Database & files
None.

## Notes
- Unlimited paid new days (turns, buffs, resurrection-free daily resets) is a major balance change; an admin can only block it per player through the `allow` pref.
- The price travels as `gold=` in the link; forced navigation keeps players from changing it.
- The link is shown even when the player cannot pay, and clicking it takes everything.
