# The Tent

`classic-lotgd/thetent.php` · **Category:** Amusement Park · **Version:** 1.11 · **Author:** Kalazaar, Tweaks by DaveS
**Requires:** amusementpark (Amusement Park by Kalazaar), parkprizes (Park Prizes by Kalazaar)
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
A joke "dance show" stall on the Amusement Park midway. The player pays gold to pick a curtain and usually regrets it; backing out gives a small chance of a permanent hitpoint.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this dance-show stall.

## What it does
- Appears on the Amusement Park's first street (`amusementpark-street1`) under the stall name (default "The Tent").
- **Choose a Curtain** costs `gold` (default 200) and counts as a visit; `maxvisit` (default 3) visits per day.
- After paying the player picks curtain 1–3 (the result is actually random, 1 in 3 each):
  - 1 in 3: the sexy character (`malesexy` for female players, `femalesexy` for male players) – +2 charm, lose 5% of current HP and 1 forest fight.
  - 2 in 3: Rommel in a pink thong – forest fights cut to at most 1, -1 charm, HP set to 1.
- **Maybe not** (after paying, no refund): 1 in 10 chance of +1 permanent max HP, once per dragon kill.
- Visit counter resets on new day; the permanent-HP flag resets on dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the stall | The Tent |
| owner | Who runs the Tent | `b`&Ka`6laza`&ar`b |
| gold | Cost in gold | 200 |
| maxvisit | Maximum number of tries per day | 3 |
| malesexy | Name of a sexy male character | Adonis |
| femalesexy | Name of a sexy female character | Venus |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| visit | Times visited the Tent today | 0 |
| permhp | Received a permanent hitpoint this DK | 0 |

## Hooks
- `amusementpark-street1` – stall link.
- `newday` – resets visits.
- `dragonkill` – resets `permhp`.

## Database & files
None.

## Notes
- Bug: when the player cannot afford it, the "empty hand" message shows but the payment branch still runs (it is only skipped when the visit limit is reached), so gold goes negative and the curtain choices are offered.
- Forest fights can go negative on curtain 1 (no check before `turns--`).
