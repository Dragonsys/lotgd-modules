# Money Box

`classic-lotgd/moneybox.php` · **Category:** Village · **Version:** D14-M05-Y2008 · **Author:** Dan Hall
**Requires:** None
**Source:** moneybox.zip from dragonprime-reborn.ca

## Summary
A village jackpot machine: players feed gold into a shared box, and whoever puts in the coin that pushes it past a hidden threshold wins 90% of the pot. It is a gold sink because 5% of each jackpot is removed from the game.

## What it does
- Adds "Money Box" to the fight nav section of the village set in `location`. Text refers to "Requisition tokens" (written for Improbable Island) but the currency is ordinary gold.
- The player can put in 1, 10, 100, 1,000 or 10,000 gold per click (each option shown only if they have more than that amount).
- When `contents` exceeds the hidden `capacity`, the player wins 90% of the contents; 5% stays in the box, 5% is "kept" (destroyed). A new hidden capacity between 1 and `maxcapacity` is rolled. The win is announced in the news.
- If someone else won while the player was at the machine, they are told who won and how much.
- Running totals of money played, paid out and removed are kept in settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| capacity | Money needed before the box pays out (hidden counter) | 2000 |
| maxcapacity | Maximum capacity of the box | 1000000 |
| contents | Current contents | 0 |
| location | Where the Money Box appears | game village name |
| lastjackpot | Last jackpot won | 0 |
| lastwinner | Name of the last winner | Nobody...yet |
| moneyplayed | Money put in | 0 |
| moneypaid | Money paid out | 0 |
| moneykept | Money removed from the economy | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| playercontents | Box contents when this player last looked (used to detect other winners) | 0 |

## Hooks
- `village` – Money Box link.
- `changesetting` – follows a village rename.
- `newday` – registered but not handled.

## Database & files
None.

## Notes
- Settings are read and written without locking, so simultaneous plays can lose increments or pay out twice.
- The "kept" statistic adds 5% of the contents, not of the capacity as the comment claims; the numbers are the same here.
- Admins can see the hidden `capacity` in the module settings.
