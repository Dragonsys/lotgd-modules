# Find The Brain

`improbable-island/modules/findthebrain.php` · **Category:** Req Gambling · **Version:** 2010-10-11 · **Author:** Dan Hall
**Requires:** pub_newpittsburgh (Improbable Island pub module)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A six-slot betting machine in the New Pittsburgh pub. The player bets 10 Requisition (gold) on any number of slots; one or more "brains" appear and each hit pays 50. Needs the Island's pub module and images not included in this repo.

## What it does
- **Pub (New Pittsburgh)**: "Play Find The Brain" under Games.
- The board shows six slots with checkboxes. Each ticked slot costs 10 gold.
- One brain always appears; after that, while `e_rand(0,100) > 82` (18 in 101) another draw is made, so several brains can appear (duplicates possible). Each bet slot with a brain pays 50.
- A single bet wins about 19.5% of the time, an expected return of about 98% (house edge around 2%).
- If the player cannot cover the bet, nothing is played. "Turn away" returns to `pub_newpittsburgh`.

## Settings
| Setting | Description | Default |
|---|---|---|
| played | Total money played | 0 |
| won | Total money won | 0 |

## Player preferences
None.

## Hooks
- `pub_newpittsburgh`: adds the game link. (The code also handles `village`, but that hook is not registered.)

## Database & files
Images `images/findthebrain/findthebrain_top.jpg`, `_middle.jpg`, `_bottom.jpg`, `findthebrain_<1-6>_on.jpg` / `_off.jpg`; these are not included in this repo.

## Notes
- Bets are taken from all POST values; posted values are keyed by slot number, so duplicate or out-of-range values do not give extra wins. No exploit found.
- `played` is increased even when the player cannot afford the bet.
- `$wonreq` is used without initialising it (PHP notice).
- Could run on stock core by hooking an inn or village instead of the Island pub.
