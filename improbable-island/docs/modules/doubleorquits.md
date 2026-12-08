# Double or Quits

`improbable-island/modules/doubleorquits.php` · **Category:** Req Gambling · **Version:** 2010-10-20 · **Author:** Dan Hall
**Requires:** pub_squathole (Improbable Island pub module)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A double-or-nothing slot machine in the Squat Hole pub. Each play costs 20 Requisition (gold); a win can be cashed or gambled for double. Needs the Island's Squat Hole pub and a set of images that are not in this repo.

## What it does
- **Pub (Squat Hole)**: "Play Double or Quits" under Games.
- **Play** (20 gold, needs at least 20): a roll of `e_rand(0,100) > 50` (50 in 101, about 49.5%) wins 40. Otherwise the stake is lost.
- After a win the player can **Accept** (take the shown prize) or **Gamble** (50% to double, otherwise lose everything). Prizes go 40, 80, 160 and so on without a cap.
- Expected value is slightly below even on the first play (house edge about 1%); gambling after that is a fair 50/50.
- Midgets get a different line of flavour text. "Turn away" returns to `pub_squathole`.

## Settings
| Setting | Description | Default |
|---|---|---|
| played | Total money played | 0 |
| won | Total money won | 0 |

## Player preferences
None.

## Hooks
- `pub_squathole`: adds the game link.

## Database & files
Displays `images/doubleorquits/doubleorquits_lose.jpg` and `doubleorquits_<prize>.jpg`; these images are not included in the repo, and there is no image for prizes beyond whatever the Island shipped.

## Notes
- The prize is carried in the link query string (`prize=`); forced navigation prevents tampering, but the value is not stored server-side.
- `debug()` prints the played/won totals on every page.
- The "Play" nav for players without 20 gold uses an empty link, so it shows as plain text.
- Could run on stock core by hooking into an inn or village instead of `pub_squathole`.
