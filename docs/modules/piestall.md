# Pie Throwing Stall

`classic-lotgd/piestall.php` · **Category:** Amusement Park · **Version:** 1.12 · **Author:** Kalazaar, tweaks by DaveS
**Requires:** amusementpark, parkprizes
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
Amusement Park midway stall where players pay to throw a cream pie at another player, who suffers (or enjoys) a random effect the next time they enter a village. Also a park random event where the player gets hit by a pie.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving the pie stall out of Resurrection Enhanced.

## What it does
- **Midway nav** "Pie Toss". Each throw costs `gold` (default 100), at most `throwmax` throws per day (default 3).
- The player searches for a victim by name and picks from the matches. The victim gets a mail and `hit` flag; a news line is posted.
- **Victim's next village visit**, one of six (equal odds): lose `charm` charm (default 2); lose 2 turns; gain `charm` charm; 15-round defense x1.05 buff; 15-round attack x0.95 debuff; gain 2 turns.
- **Park event** (on Amusement Park pages): players without a ticket are pointed to the ticket booth; ticket holders get one of the same six effects immediately. After it fires, the module changes the park event chance to 0, and a new day restores it to 100 for players who saw it.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Stall name | Pie Toss |
| gold | Cost of a pie | 100 |
| charm | Charm gained/lost | 2 |
| throwmax | Maximum throws per day | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| thrown | Pies thrown today | 0 |
| hit | Has been hit (effect pending) | 0 |
| rand | Saw the random event today | 0 |

## Hooks
- `amusementpark-street1`: stall nav.
- `newday`: resets counts; re-enables the event.
- `village`: applies a pending pie hit.
- Event hook `amusementpark` (chance 100, changed at runtime).

## Database & files
No tables.

## Notes
- The event's chance is changed with `module_addeventhook()` at runtime, which rewrites the global event-hook row for all players, not just the one who saw it.
- `$op==httpget('op')` is a comparison, so `$op` is undefined (the branch happens to run anyway).
- Gold is taken when the name form is shown, before a victim is chosen; abandoning the search wastes the throw money.
- The event text uses an `owner` setting that this module does not define. Turns can go negative.
