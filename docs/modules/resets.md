# DK Resets: Align/Gems

`classic-lotgd/resets.php` · **Category:** Administrative · **Version:** 3.1 · **Author:** DaveS
**Requires:** None (alignment part needs the alignment module)
**Source:** resets.zip from dragonprime-reborn.ca

## Summary
On each dragon kill it takes away a share of the player's gems and can reset or pull back the player's alignment toward neutral.

## Resurrection compatibility
**Not planned for conversion.** The game already decides what a dragon kill keeps and what it resets. Taking a share of the gems is one more rule on top of that, and the pull of alignment toward neutral belongs to the planned alignment module. I removed the converted copy.

## What it does
On the `dragonkill` hook:
- **Gems:** the player keeps `percentgems` percent of their gems (default 50, rounded); if any are lost they are told how many.
- **Alignment** (only when the alignment module is active):
  - `resetalignment` = Reset: alignment is set to `resetalignto` (default 45).
  - `resetalignment` = Adjust: alignment is moved `improvealign` percent (default 50) of the way toward 45.
  - Neither (default): unchanged.

## Settings
| Setting | Description | Default |
|---|---|---|
| resetalignment | Neither / Reset / Adjust alignment at DK | 0 (Neither) |
| resetalignto | If Reset: value to set alignment to | 45 |
| improvealign | If Adjust: percent to move alignment toward 45 | 50 |
| percentgems | Percent of gems kept after a DK | 50 |

## Player preferences
None.

## Hooks
- `dragonkill`: gem and alignment changes.

## Database & files
None.

## Notes
- Adjust mode is wrong for players below 45: the result is `45 + (45 - align) * (1 - pct)`, which flips an evil player to the good side of neutral instead of moving them toward 45.
- The gem message starts with a stray double backtick (`` ``n ``).
