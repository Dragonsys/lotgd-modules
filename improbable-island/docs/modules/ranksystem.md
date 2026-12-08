# Rank System

`improbable-island/modules/ranksystem.php` · **Category:** General · **Version:** 2008-12-09 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets players choose a difficulty rank for each dragon-kill run ("Drive Kill" on Improbable Island). Higher ranks make monsters much stronger and gems rarer; the number of kills at each rank shows in the player's bio. It uses only stock hooks and would run on a stock server with the flavour text changed.

## What it does
- New players start at rank 1. After every dragon kill the rank is reset to 0 and the completed rank is counted. On the next forest or village visit, a player with rank 0 is redirected to "Judge Yourself", where The Watcher asks them to pick a rank:
  - Ranks 1–7. Rank 8 ("Bastard Rank") is offered only after completing at least one rank-7 run.
- The chosen rank is applied as a permanent buff (survives new day) on monsters:

  | Rank | Monster attack and defence |
  |---|---|
  | 1 | normal |
  | 2 | ×1.1 |
  | 3 | ×1.25 |
  | 4 | ×1.5 |
  | 5 | ×2 |
  | 6 | ×4 |
  | 7 | ×10 |
  | 8 | ×25 |

- Forest gem chance is reduced by rank² percent (rank 2: 4%, rank 8: 64%).
- At rank 8 the healer charges double (`healmultiply` = 2.0).
- In the graveyard (Ramius favours menu), a player above rank 1 can ask to drop one rank.
- The bio shows kills at each rank, the current rank, and the average rank per dragon kill.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| rank | Current difficulty rank (0 = must choose) | 1 |
| rank1 … rank7 | Completed runs at rank 1–7 | 0 |
| rank8 | Completed Bastard Rank runs | 0 |

## Hooks
- `forest`, `village` – redirect to the rank choice when rank is 0; re-apply the rank buff.
- `dragonkill` – counts the run and resets rank to 0.
- `ramiusfavors` – "lower your Rank" option in the graveyard.
- `newday` – re-applies the buff.
- `alter-gemchance` – lowers forest gem chance.
- `healmultiply` – double healing cost at rank 8.
- `biostat` – rank statistics in bios.

## Database & files
No tables. The bio query reads `accounts.dragonkills`.

## Notes
- The `offer` page calls `page_header()` and `page_footer()` twice (once inside the case and once at the end of the run function), which can produce a doubled or broken page.
- The bio query inserts `$args['acctid']` into SQL unquoted; the value comes from core's bio page, not directly from the player.
- `$rank` on the start page comes from the query string; forced navigation limits it to the offered values (rank 8 only when unlocked).
- All text refers to Improbable Island lore (The Watcher, FailBoat, Drive Kill), but there are no code dependencies on Improbable Island modules.
