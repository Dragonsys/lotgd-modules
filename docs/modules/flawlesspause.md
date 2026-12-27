# Flawless Enemy Pause

`classic-lotgd/flawlesspause.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Denies the "perfect fight" bonus forest turn after a streak of 3–5 flawless victories, so players cannot chain extra turns indefinitely.

## Resurrection compatibility
**Not planned for conversion.** A small tweak to the flawless-fight streak and its rewards, not worth a module of its own. I removed the converted copy.

## What it does
- Counts consecutive flawless victories in the PHP session (`$session['done_flawless']`); a victory where the enemy did damage resets it.
- At the start of each forest fight, if the streak is at least a random 3–5, the fight gets the `denyflawless` option with the message "Puh, you need some time to rest after all these fights and receive NO extra turn." and the counter resets. Core `forestvictory()` then gives no extra turn for a flawless win.

## Settings
None.

## Player preferences
None.

## Hooks
- `battle-victory`: updates the streak.
- `forestfight-start`: sets `denyflawless`.

## Database & files
None.

## Notes
- Shares the `$session['done_flawless']` counter with `flawlessboost`; with both active, each victory counts twice and the pause also resets the boost.
- The counter is session-only and resets on logout.
