# Flawless Enemy Boost

`classic-lotgd/flawlessboost.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Makes forest enemies stronger the more flawless (no damage taken) fights a player wins in a row, to slow down "perfect fight" farming.

## Resurrection compatibility
**Not planned for conversion.** A small tweak to the flawless-fight streak and its rewards, not worth a module of its own. I removed the converted copy.

## What it does
- Counts consecutive flawless victories in the PHP session (`$session['done_flawless']`); any victory where the enemy did damage resets it to 0.
- When a forest creature is scaled (`buffbadguy`), its attack and defense are multiplied by 1.15 to the power of the streak (e.g. 3 flawless wins in a row: x1.52).
- The counter lives only in the session, so it resets on logout.

## Settings
None.

## Player preferences
None.

## Hooks
- `battle-victory`: updates the streak.
- `buffbadguy`: applies the multiplier.

## Database & files
None.

## Notes
- Shares the same `$session['done_flawless']` counter with `flawlesspause`; with both active, each victory is counted twice.
- `output_notl($creature['firstroundmessage'])` uses an undefined variable (prints nothing, raises a notice).
- `forest_scaling` uses the same display name ("Flawless Enemy Boost") but is a different module.
