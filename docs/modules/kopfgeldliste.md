# Kopfgeldliste (Bounty List)

`classic-lotgd/kopfgeldliste.php` · **Category:** Stadttor · **Version:** 1.0 · **Author:** BansheeElhayn
**Requires:** None (reads the `bounty` table created by Dag Durnick, `dag`)
**Source:** stadttor-pack.zip from dragonprime-reborn.ca

## Summary
German-language popup showing the players with the highest open bounties, linked from the character stats sidebar.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Adds "Kopfgeldliste: Anzeigen" to the Vital Info section of the stats bar; it opens a popup window.
- The popup lists up to `max` players with open bounties (status 0), sorted by total bounty. Columns: name, bounty, level, DKs, sex, location, alive/dead, online/offline. A button refreshes the list.

## Settings
| Setting | Description | Default |
|---|---|---|
| max | Maximum number of players shown (10–100) | 25 |

## Player preferences
None.

## Hooks
- `charstats` – the popup link.

## Database & files
Reads `bounty` (from the `dag` module) and `accounts`.

## Notes
- Very inefficient: it runs one bounty query for every acctid from 0 to the highest account ID, plus one account query per target, on every view.
- The table rows start with `</td><td>` instead of `<tr><td>`, so the HTML is malformed (browsers usually cope).
- Breaks with an SQL error if the `bounty` table does not exist (dag not installed).
- The author field contains an HTML link.
