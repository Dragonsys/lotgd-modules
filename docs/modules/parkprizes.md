# Amusement Park Prize Stall

`classic-lotgd/parkprizes.php` · **Category:** Amusement Park · **Version:** 1.4 · **Author:** Kalazaar, tweaks by DaveS
**Requires:** amusementpark (not declared)
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
Part of the Amusement Park package: the stall where players trade vouchers won at the park's games for toy prizes, kept or mailed to a friend, plus a "prizes won" ranking. It also owns the `entered` pref that the whole park uses to know whether a player has a ticket today, and a forest event that gives a free ticket.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert the Prize Stall.

## What it does
- **Midway nav** "Prize Stall": lists prizes and their voucher cost. Default prizes: Stuffed Penguin Small (1), Stuffed Penguin Large (5), Teddy Bear Small (1), Teddy Bear Large (5), Giant Panda (10).
- Choosing a prize the player can afford: **Keep** it (vouchers deducted, `won` +1) or enter a recipient name to **send** it with a note; the recipient gets a system mail.
- **Park Hall of Fame** link "Park Prizes": top `list` players by prizes won.
- **Forest event** (chance 100 while the park is open and the player has not entered today): a free one-day park ticket (`entered` = 1).
- **Grotto**: "Park Prizes Editor" for players with the `canedit` pref, to add/edit/delete prizes.
- New day resets `entered`.

Vouchers themselves are awarded by the other park game modules (archery, dunk tank, etc.).

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Stall name | Prize Stall |
| owner | Who runs the stall | Priestly |
| list | Players listed on the HoF | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| voucher | Vouchers left | 0 |
| won | Total prizes bought | 0 |
| canedit | Can access the prizes editor | 0 |
| entered | Entered the park today (ticket) | 0 |

An undeclared `item` pref holds the prize being chosen.

## Hooks
- `amusementpark-street1`: Prize Stall nav.
- `amusementparkhof-footer`: HoF link.
- `superuser`: editor link for `canedit` players.
- `newday`: resets `entered`.
- Event hook `forest`: free ticket.

## Database & files
Creates table `parkprizes` (prizeid, name, voucher) with five default prizes; dropped on uninstall.

## Notes
- **Security:** the send step takes the voucher cost from a hidden POST field (`voucher`) and the recipient account id from another (`recip`), and never checks the player's vouchers afterwards. A player can post `voucher=0` (free prizes) or a negative number (gain vouchers), and can mail any account. The prize name is also taken from POST, so arbitrary text can be mailed as a "prize".
- `each()` in the install code is removed in PHP 8 (install fails).
- On the send confirmation page `$gift` is undefined (the assignment was glued into a comment), so the prize name is blank; `$prize` in the card check is also undefined.
- The prize list page nests a second query loop inside the first, so the table is only printed once by accident.
- The editor page has no superuser check of its own; it relies on the Grotto nav.
