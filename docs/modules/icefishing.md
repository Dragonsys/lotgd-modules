# Wholly Mackerel Ice Fishing

`classic-lotgd/icefishing.php` · **Category:** Village · **Version:** 2.1 · **Author:** Kalisiin and DaveS, HOF by Iori
**Requires:** icetown (Ice Town by Shannon Brown)
**Source:** icefishing.zip from dragonprime-reborn.ca

## Summary
An ice-fishing shop in the Ice Town village. Players buy a license, rent a shack for gold and a forest turn, and cast for six coloured fish; catching all six earns gems and a rainbow-trout trophy that can be traded for a combat minion. Includes a Hall of Fame list.

## What it does
- **Village nav** "Wholly Mackerel Ice Fishing" (market section) in the icetown module's village.
- **License:** one-time `licensecost` gold; it is taken back each time a rainbow is completed.
- **Renting:** `cost` gold + 1 forest turn gives `perday` casts; up to `rent` rentals a day.
- **Each cast** (1–40 roll): 2.5–5% each to catch one of six fish (Red Snapper, Orange Roughy, Yellow Perch, Green Pollock, Bluegill, Purple Anthias), some of those rolls also cost 2 HP (not below 1); several "nothing" outcomes; 3 rolls cost 2 HP; 5 rolls are false alarms that refund the cast. Roll 39 is a mishap sub-table: falling through the ice (half turns and HP 1, or with a rescued mermaid −5 turns and half HP; fishing over for the day), losing 400 gold, or a twisted ankle (HP loss, −0.8 attack/defense buff for 20 rounds, sometimes −2 charm). Roll 40 rescues a mermaid: +2 charm and protection from the worst ice fall today.
- **Completing a rainbow** (all six colours caught): +2 gems, +1 `rainbow` trophy, news item; the fish set and license are reset.
- **Trophy Exchange:** spend trophies for a buff lasting 10 rounds per trophy that survives new days: Mermaid (defense ×1.25 plus damage reflection) or Merman (attack ×1.35). Both use the same buff slot.
- **Hall of Fame:** "Best Ice Fishermen" under Warrior Rankings, ranked by trophies then total fish caught, 25 per page.
- New day resets casts, rentals and the mermaid flag.

## Settings
| Setting | Description | Default |
|---|---|---|
| perday | Casts per rental | 10 |
| licensecost | Fishing license cost (gold) | 200 |
| cost | Cost of renting a shack and equipment (gold) | 100 |
| rent | Rentals allowed per day | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tries | Casts used in the current rental | 0 |
| mermaid | Caught a mermaid today | 0 |
| rented | Rentals today | 0 |
| license | Has a license | 0 |
| rainbow | Rainbow trophies earned (lifetime) | 0 |
| rainbowspent | Trophies spent | 0 |
| fishtotal | Total fish caught | 0 |
| fish1 ... fish6 | Caught fish of colour N in the current set | 0 |

## Hooks
- `village` – shop nav in Ice Town.
- `newday` – resets daily prefs.
- `changesetting` – meant to follow village renames, but updates a non-existent `where` setting.
- `footer-hof` – Hall of Fame link.

## Database & files
Reads `module_userprefs` and `accounts` for the HoF (`modules/icefishing/icefishing_hof.php`).

## Notes
- The Rules page offers "Go Fishing" to a licensed player who has not started a rental and has neither the gold nor a turn; following it starts a rental anyway, driving gold and turns negative.
- Trophy amounts are taken from POST with `abs((int))`, so negative input is not a problem.
