# Jeweler Addon - BioStats Display/Gift

`classic-lotgd/jewmod.php` · **Category:** Village · **Version:** 1.01 · **Author:** Oliver Brendel - adds to Jeweler by Shannon Brown
**Requires:** jeweler 1.1
**Source:** jewmod.zip from dragonprime-reborn.ca

## Summary
Add-on for the core Jeweler module that lets players send a piece of jewelry they own to another player as a gift. Has a duplication bug and SQL injection; review before enabling.

## Resurrection compatibility
**Not planned for conversion.** I left the jewelry gift add-on out.

## What it does
- At the bottom of the Jeweler page, for each item the player holds (ring, bracelet, necklace, amulet, choker), adds "Send <item> as a gift" (only if `jewels_as_gifts` is on).
- The player searches for a name, picks a recipient from a dropdown and confirms. If the recipient does not already hold that item type, they get it (their jeweler `<type>held` pref set to 1, `totalheld` +1) and a system mail. The sender loses the item and `totalheld` goes down by 1.
- Install fails if the jeweler module is not installed.

## Settings
| Setting | Description | Default |
|---|---|---|
| jewels_as_gifts | Can a user send jewel items to a player as a gift? | 1 |

## Player preferences
None.

## Hooks
- `footer-jeweler` – gift navs on the Jeweler page.

## Database & files
Reads and writes the jeweler module's rows in `module_userprefs` directly (`REPLACE INTO`). Reads `accounts`.

## Notes
- **Security / exploit:** the donate step never checks that the sender still holds the item, and the result page re-offers the same form target. A player can resubmit the form with different recipients and hand out unlimited copies of one item. `totalheld` can go negative.
- **Security:** the POSTed `to` value (`acctid|name`) is put into SQL without escaping or casting (`userid='...'`, `WHERE acctid=` unquoted), so it is SQL-injectable.
- A player can pick themselves as recipient.
- Uses `each()` (removed in PHP 8). `$limit` is undefined in the search query. The version in getmoduleinfo (1.01) lags the changelog (1.03).
