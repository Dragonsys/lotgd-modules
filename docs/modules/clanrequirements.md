# Clan Requirements

`classic-lotgd/clanrequirements.php` · **Category:** Clan · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Requires a minimum number of dragon kills before a player can found a clan.

## What it does
- On the clan page for clanless players (no `op`, or after withdrawing an application), players with fewer than `mindks` dragon kills have the "create a new clan" link (`clan.php?op=new`) blocked, and the clan registrar explains they must kill "you-know-whom at Level 15" that many times first.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindks | How many DKs founders need (1–30) | 8 |

## Player preferences
None.

## Hooks
- `footer-clan` – blocks the new-clan nav and prints the message.

## Database & files
None.

## Notes
- Only the nav is blocked; this is effective because core forced navigation rejects links that were not offered.
