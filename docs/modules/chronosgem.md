# Chronos Gem

`classic-lotgd/chronosgem.php` · **Category:** Lodge · **Version:** 1.01 · **Author:** Enhas, based on racestorm by Chris Vorndran
**Requires:** None
**Source:** chronosgem.zip from dragonprime-reborn.ca

## Summary
A Hunter's Lodge item bought with donation points that the player can later use to get an immediate new day. Gems are stackable.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Its whole purpose is an instant extra new day bought with Lodge points; core allows one new day per game day. Details: chronosgem.php:103-112 ("usegem") only decrements the gem and links to newday.php expecting a fresh day. Core: lib/newday_daily.php:126-130 `resurrection_newday_eligible()` returns false once lastnewday equals today, and lib/newday_daily.php:174,193 run the new day only when eligible, so the gem is consumed for nothing. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Lodge**: "Buy a Chronos Gem (N points)" link. If the player has at least `cost` unspent donation points they are offered Yes/No; Yes spends `cost` points and adds one gem to `hasgem`.
- **Village**: while the player holds at least one gem, a "Use a Chronos Gem" link appears in the village's "other" nav section. Using it removes one gem, writes a debuglog entry, and sends the player to `newday.php`, giving a full new day.
- The Lodge points description (`pointsdesc`) lists the item and its price.
- There is no daily limit; a player with several gems can use them back to back.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Chronos Gem cost in Lodge / donation points | 175 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasgem | How many Chronos Gems the player has | 0 |

## Hooks
- `village`: "Use a Chronos Gem" link when the player owns one.
- `pointsdesc`: description line on the Lodge points page.
- `lodge`: purchase link.

## Database & files
None.

## Notes
- The `yes` step does not re-check the points balance; it relies on the nav flow from `start`, which does check it.
- The `usegem` step calls `page_header()` a second time (harmless).
- Sending the player straight to `newday.php` works because core grants a new day there; the gem effectively bypasses the normal daily timer, so price it accordingly.
