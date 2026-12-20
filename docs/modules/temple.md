# Temple of Shadow and Light

`classic-lotgd/temple.php` · **Category:** Gardens · **Version:** 1.51 · **Author:** Chris Vorndran
**Requires:** alignment 1.76 (Chris Vorndran)
**Source:** temple1.zip from dragonprime-reborn.ca

## Summary
A forest event where players help or harm people in distress to shift their alignment and earn points, and a temple in the Gardens where those points buy specialty uses, attack or defense.

## What it does
- **Forest event** (chance 100): players with non-zero alignment hear cries for help and choose:
  - **Help Them**: alignment +`alignamnt`, +1 point.
  - **Destroy Them**: alignment -`alignamnt`, +1 point (with grim descriptions of the victim dying).
  - After `times` uses per dragon kill, the quota is reached and a faerie turns the player away.
- **Temple** ("Temple of Shadow and Light" under Explore in the Gardens): spend points on
  - Increase Specialty (`speccost`, 1 point): one specialty use via `increment_specialty()`;
  - Increase Attack or Defense (`statcost`, 6 points): +1 permanent attack or defense.
- On dragon kill the per-DK counter and quota reset (points are kept).

## Settings
| Setting | Description | Default |
|---|---|---|
| times | Times the special can be used per DK | 20 |
| alignamnt | Alignment change per use | 5 |
| speccost | Point cost of a specialty increase | 1 |
| statcost | Point cost of attack/defense | 6 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| used | Times the special was found this DK | 0 |
| points | Points earned | 0 |
| quota | Quota filled for this DK | 0 |

## Hooks
- `gardens` – temple nav.
- `dragonkilltext` – resets `used`/`quota`, flavour text.
- Event hook `forest` – chance 100.

## Database & files
None. Uses `modules/alignment/func.php` and alignment settings `goodalign`/`evilalign`.

## Notes
- With defaults, each DK yields 20 points, i.e. about +3 permanent attack/defense per DK plus leftover points; points carry over between DKs.
- The `statcost` setting string uses a period instead of a comma before `int`, so it is shown as a plain text field.
- Players with alignment exactly 0 never get the choice.
- The "quota reached" text checks `good` and `bad` with `if/if/else`, so good-aligned players are called "normal".
