# Cedrik's Lottery

`classic-lotgd/lottery.php` · **Category:** Inn · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
A daily lottery run from the inn. Players pick four digits; if their digits match the day's draw in any order they share a rolling jackpot, paid into their bank.

## What it does
- **Inn nav:** "<barkeep>'s Lottery" under "Things to do". Shows the current numbers, jackpot and last winners.
- **Buying:** one ticket per round, `ticketcost` (100) gold; pick four digits 0–9 (sorted, so order doesn't matter). `percentbleed`% (50%) of each ticket is kept "for injured forest creatures"; the rest goes into the jackpot.
- **Draw:** once per game day (`newday-runonce`), four random digits are drawn and sorted. Every stored pick that matches is counted; the jackpot is split evenly between them and reset to `basepot` (0). With no winners the jackpot rolls over.
- **Payout:** at the player's next new day, if their pick matches the current numbers, the prize goes into their bank and a news item is posted. Their pick is then cleared.

## Settings
| Setting | Description | Default |
|---|---|---|
| basepot | Base pot after a win | 0 |
| ticketcost | Gold per ticket | 100 |
| percentbleed | Percentage kept back from each ticket | 50 |
| currentjackpot | Current jackpot | 0 |
| roundnum | Lottery round number (view only) | 0 |
| todaysnumbers | Last numbers (view only) | 0000 |
| prize | Last jackpot share | 0 |
| howmany | How many people the prize was split among | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| pick | Numbers chosen | (empty) |
| roundnum | Round the numbers were chosen in | 0 |

## Hooks
- `newday` — shows today's numbers and pays a winning ticket.
- `newday-runonce` — runs the draw.
- `inn` — lottery link.

## Database & files
None (counts matching picks in `module_userprefs`).

## Notes
- A pick stays in the draw until the player's own next new day. If a player doesn't log in for several game days, their ticket is counted in every draw in between, but is only paid if it matches the numbers current when they finally log in. A counted winner who misses the day loses their share (it was already taken out of the jackpot).
- Posted `lotto[]` values aren't validated as single digits.
- The win message has a stray `^` ("`^^%s").
