# PvP Balancing based on DKs

`classic-lotgd/pvpbalance.php` · **Category:** PVP · **Version:** 1.04 · **Author:** Oliver Brendel, idea from XChrisX
**Requires:** None
**Source:** pvpbalance.zip from dragonprime-reborn.ca

## Summary
Restricts PvP targets by dragon kills, so veterans cannot attack much newer players (and optionally the reverse). Simple and self-contained.

## What it does
- When the PvP target list is built, targets outside the allowed dragon-kill range are marked invalid.
- **Lower bound** (on by default): a target may be at most `adjustment` DKs below the attacker (default 5). With `relativedown` on (default), the bound is widened to `ceil(DKs × relativitydown% + 0.5)` if that is larger (default 15%).
- **Upper bound** (off by default): a target may be at most `adjustmentup` DKs above the attacker (default 10), widened the same way by `relativityup`% when `relativeup` is on.
- Players in the same location who were excluded are listed in a message: "You see X sleeping here, yet you dare not to attack such a young foe / frightening foe."

## Settings
| Setting | Description | Default |
|---|---|---|
| adjustment | Target can be how many DKs lower than attacker | 5 |
| adjustmentup | Target can be how many DKs higher than attacker | 10 |
| attacklower | Lower limit active | 1 |
| attackhigher | Upper limit active | 0 |
| relativedown | Also allow targets x% lower in DKs (adds to the minimum) | 1 |
| relativitydown | Percent for the lower relative limit | 15 |
| relativeup | Also allow targets x% higher in DKs | 0 |
| relativityup | Percent for the upper relative limit | 15 |

## Player preferences
None.

## Hooks
- `pvpmodifytargets` (priority 100): marks out-of-range targets invalid and prints the notice.

## Database & files
None.

## Notes
- Uses `each()`, removed in PHP 8.
- When the upper limit is active, each excluded high-DK target is printed twice (once per name inside the loop and again in the summary line).
- The header says version 1.05 added percentages, but `getmoduleinfo` reports 1.04.
