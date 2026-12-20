# Quicksand

`classic-lotgd/quicksand.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Shannon Brown
**Requires:** None
**Source:** quicksand.zip from dragonprime-reborn.ca

## Summary
A forest hazard: the player falls into quicksand, loses forest fights while struggling, and is always rescued with 1 hit point left. Staying still is the cheapest choice, but a mount may be lost.

## What it does
- Forest event, weight 100 when the player qualifies, otherwise 0. It qualifies only if they have at least `dkprot` dragon kills (default 0), no more than `ffprot` forest fights left (default 10), and last fell in more than `dayprot` days ago (default 5).
- Every page of the event costs one forest fight (if any are left).
- On falling in, there is a 1 in 5 chance of panicking straight away; otherwise the player chooses:
  - **Yell for help** or **Wade out**: two or three more "HELP!"/"SAVE ME!" pages, each costing a forest fight, until a traveller pulls them out. HP set to 1.
  - **Stay perfectly still**: a traveller (or the player's mount, which fetches help) rescues them immediately. HP set to 1. If the player has a mount there is a 1 in 20 chance it sinks and is lost for good (mount and mount buff removed).
- New day increments the days-since-last-fall counter and resets the panic counter.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkprot | Protect users under this many DKs | 0 |
| ffprot | Protect users with more than this many remaining fights | 10 |
| dayprot | Days between falls (0 = no spacing) | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lastsink | Days since the player last fell in | 0 |
| tcount | Panic turns this event | 0 |

## Hooks
- `newday`: increments `lastsink`, resets `tcount`.
- Event hook `forest` via `quicksand_sinktest()` (0 or 100).

## Database & files
None.

## Notes
- With the default `lastsink` of 0 and `dayprot` 5, a new player cannot fall in until their sixth new day.
- Losing a mount is permanent; there is no refund.
