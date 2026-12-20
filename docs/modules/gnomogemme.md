# Gem's Gnome

`classic-lotgd/gnomogemme.php` · **Category:** Forest Specials · **Version:** 1.10 · **Author:** Excalibur
**Requires:** None
**Source:** gnomogemme098.zip from dragonprime-reborn.ca

## Summary
A forest gambling event: a gnome with a bag of gems lets the player pay gems to guess dice rolls on dice with an increasing number of faces. Winnings multiply each round, capped by the gnome's server-wide gem stash, which grows from players' stakes.

## What it does
- Forest special event (chance 100). The player can **Continue** or leave (leaving costs 1 forest turn).
- After the rules, **I wanna play** costs 1 gem the first time; each retry in the same encounter costs one more gem (2, 3, ...). Paid gems go into the gnome's stash. A player who cannot pay loses 2–4 forest turns to a spell.
- Rounds use dice of `basedice` (6) up to `basedice`+5 (11) faces. The player types a number:
  - Round 1: exact hit = 3 gems in the stake, adjacent number = 2 gems.
  - Rounds 2–6: exact hit triples the stake, adjacent doubles it.
  - A miss in any round empties the stake; the player may pay again to restart or leave.
  - The first two rounds are mandatory; from round 2 on the player can retire and collect.
- On collecting, the payout is capped at the gnome's current stash and removed from it. The stash never drops below `basegemgnome` (50); it is topped up to that at the start of each event.
- The page shows the gnome's stash and the current stake in the corner.

## Settings
| Setting | Description | Default |
|---|---|---|
| basegemgnome | Minimum number of gems owned by the gnome | 50 |
| basedice | Lowest number of dice faces | 6 |

Hidden setting `gnomogemme` holds the gnome's current gem stash.

## Player preferences
None. Stake and cost are kept in `$session['gemwin']` / `$session['gemtopay']`.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None. Prints a credit link to `http://www.ogsi.it`.

## Notes
- The "can't pay" penalty assigns the capped value to a misspelled `$loseturns`, so the full 2–4 turns are subtracted and turns can go negative.
- The submit button label uses an undefined `$choosenumber` (the translated text is in `$choosenum`), so the button is blank.
- The event calls `page_header()`/`page_footer()` itself and reseeds PHP's RNG with `srand()` on every page.
- The stash floor means the gnome always has at least 50 gems to pay out, so a lucky streak can mint up to 50+ gems.
- The guessed number is POSTed and only range-checked; it is not used in SQL.
