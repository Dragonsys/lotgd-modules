# Hoj's Restaurant

`classic-lotgd/hojsrest.php` · **Category:** Village · **Version:** 3.1 · **Author:** DaveS and Chris Vorndran
**Requires:** None
**Source:** hojsrest0.zip from dragonprime-reborn.ca

## Summary
A village restaurant where players buy a table for the day and pay to invite other players, giving them a private chat area. Tables and their conversations are cleared every game day.

## What it does
- Link (name from `restname`) in the market section of `restloc`.
- **Reserve a Table** for today's price `rprice`. Each system new day the price is re-rolled at 85–115% of `tprice` (default 200). One reservation per player per day.
- **Invite Someone** (costs `rprice` per invitation): search players by name and pick one. They get a system mail and an invitation to your table number. A player can hold only one invitation; a new one replaces the old.
- **Table page**: shows who is sitting there (players at that table who are online) and a commentary section `hojsrest<N>`.
- **Surrender** the reservation: invitations to that table are revoked. With unlimited tables the player may reserve again; with limited tables they may not.
- **Limited tables** (`tablenum` >= 0): when 10% or fewer tables remain, the maître d' asks for a bribe of 10% of the price. Each bribe has a 50% chance of getting a table.
- **System new day**: all reservations/invitations are cleared, table commentary is deleted, and players who were sitting at a table are sent back to the entrance on their next visit.

## Settings
| Setting | Description | Default |
|---|---|---|
| restname | Restaurant name | Hoj's Restaurant |
| restloc | Village where it appears | game's village name |
| tprice | Base table price | 200 |
| rprice | Today's table price (set daily) | 200 |
| tablenum | Number of tables (-1 = unlimited) | -1 |
| tabcount | Tables occupied today (internal) | 0 |
| usedtab | Next table number to assign (internal) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| resertoday | Reserved a table today | No |
| restabnum | Reserved table number | 0 |
| invitenum | Table number invited to | 0 |
| current_table | Table the player is currently at | 0 |
| kicked_out | Was removed from a table at new day | No |

## Hooks
- `village`: restaurant link.
- `changesetting`: follows a village rename.
- `newday-runonce`: clears all reservations, prefs and table commentary; rolls a new price.
- `newday`: marks players who were at a table as kicked out.

## Database & files
Commentary sections `hojsrest1`, `hojsrest2`, … (deleted daily). Bulk-updates `module_userprefs`. Helper files: `modules/hojsrest/hojsrest.php` (page logic) and `modules/hojsrest/hojsrest_func.php` (table assignment, navs, who's-here query).

## Notes
- **Security:** the invite search puts the POSTed `name` into `WHERE name LIKE '$search'` without escaping (it only inserts `%` between characters), an SQL injection.
- `$session[user][name]` (unquoted keys) is fatal on PHP 8, breaking invitations.
- `rprice` is not rounded, so prices can have decimals.
- The bribe path checks `tabcount > tablenum`, allowing one table more than the limit.
- Daily reset also writes junk settings `table1`, `table2`, … and `resertoday` as module settings.
- Table pages rely on the navigation for access, so anyone given the link can read and post.
