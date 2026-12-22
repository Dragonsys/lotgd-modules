# Mouse Racing

`improbable-island/modules/mouseracing.php` · **Category:** Req Gambling · **Version:** 2010-09-23 · **Author:** Dan Hall
**Requires:** None declared (needs pub_kittania)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A gold gambling machine in the Kittania pub: bet 10 gold on any of five mechanical mice, which race to a finish line; faster mice pay less, the slow purple mouse pays a growing jackpot. Needs the Improbable Island pub_kittania module for its hook and return link, plus race images not in the repo; otherwise it uses only stock features.

## What it does
- **Pub nav** (Kittania pub, `pub_kittania` hook): Games > **Play Mouse Racing**.
- The board shows five mice with checkboxes; the player ticks one or more and presses **Bet!**. Each ticked mouse costs 10 gold; the player must have enough gold for all bets.
- The race runs in steps. Each step a random mouse moves forward by an amount that depends on its speed: mouse 1 is fastest and mouse 5 slowest, with base values of 42, 34, 30, 28 and 20, and each step is 50–200% of the base divided by 10. The first mouse to reach 30 wins, and the board is redrawn at 5, 10, 15, 20 and 25.
- Payouts if the winning mouse was bet on: mouse 1 = 20, 2 = 40, 3 = 60, 4 = 80, 5 (purple) = current jackpot, which then resets to 200.
- Every paid race adds 5 to the jackpot. Totals played and won are tracked in settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| played | Total money played (statistic) | 0 |
| won | Total money won (statistic) | 0 |
| jackpot | Jackpot on the purple mouse | 200 |

## Player preferences
None.

## Hooks
- `pub_kittania` – Play Mouse Racing nav.

## Database & files
No tables. Expects images in `images/mouseracing/` (`mouseracing_top.jpg`, `mouseracing_bottom.jpg`, `mouseracing_<1-6>_<1-5>.jpg`), not included in the repo.

## Notes
- Needs pub_kittania (hook and the `pub_kittania&op=continue` return link).
- The jackpot paid is taken from the `jackpot` value in the form URL (set from the setting when the board was drawn), so a stale board can pay an old jackpot amount after someone else has won it.
- Bets are built from every POSTed value; extra fields cost 10 gold each but only values 1–5 can win, so tampering only costs the player.
- `played` is increased even when the player cannot afford the bet.
