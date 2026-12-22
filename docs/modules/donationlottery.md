# Cedrik's lottery

`classic-lotgd/donationlottery.php` · **Category:** Inn · **Version:** 1.01 · **Author:** Eric Stevens, modified by Oliver Brendel to use DP
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A version of the core village lottery that is bought with gold but pays out donation points. Players pick four digits; if their digits match the daily draw (in any order) they share the jackpot.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving Cedrik's lottery unconverted.

## What it does
- **Inn**: "<barkeep>'s Donation Lottery" nav. The page shows today's numbers, the current jackpot, last winners and the player's ticket.
- **Buying**: one ticket per draw for `ticketcost` gold (default 100). The player picks four digits 0–9; they are stored sorted, so order does not matter.
- **Draw** (`newday-runonce`, once per game day): four random digits, sorted. All tickets matching exactly split `currentjackpot` evenly; the jackpot then resets to `basepot`. With no winner the jackpot rolls over.
- **Player's new day**: shows the numbers; a winning ticket credits the prize in donation points (with a news line and debug log). The ticket is cleared after its draw.

## Settings
| Setting | Description | Default |
|---|---|---|
| basepot | Donation points in the base pot | 0 |
| ticketcost | Gold per ticket | 100 |
| percentbleed | Percent kept "for injured forest creatures" (unused) | 50 |
| currentjackpot | Current jackpot in donation points | 0 |
| roundnum | Lottery round number (view only) | 0 |
| todaysnumbers | Last numbers (view only) | 0000 |
| prize | Last jackpot per winner | 0 |
| howmany | Number of winners the prize was split among | 0 |
| winners | Winners and points (unused) | (empty) |
| playerexpenses | Total gold spent on tickets | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| pick | Numbers chosen | (empty) |
| roundnum | Round the numbers were chosen in | 0 |

## Hooks
- `newday` – announces numbers and pays winners.
- `newday-runonce` – runs the daily draw.
- `inn` – nav.

## Database & files
Counts winning tickets in `module_userprefs`.

## Notes
- Ticket sales no longer feed the jackpot (that code is commented out), so the pot is only what the admin puts into `currentjackpot`/`basepot`; with the defaults the prize is always 0.
- Donation points usually have real-money value on a server; decide carefully before setting a jackpot.
- The posted `lotto[]` values are not validated as digits; a crafted post only produces a ticket that cannot win, so this is harmless.
