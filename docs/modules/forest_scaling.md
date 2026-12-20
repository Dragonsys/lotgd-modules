# Flawless Enemy Boost (forest_scaling)

`classic-lotgd/forest_scaling.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Meant to weaken forest creatures for players with very high dragon kill counts (1000+). As shipped it does nothing, because the hook it needs is never registered. Its display name is copied from `flawlessboost`.

## Resurrection compatibility
**Not planned for conversion.** Unfinished: it never registers the hook it needs, so it does nothing.

## What it does
- Intended: for players with more than 999 DKs, multiply creature attack, defense and HP by 0.7 (1000–1500 DKs) or by a formula above 1500 DKs.
- Actual: install only registers `battle-victory`, which the module ignores; the `buffbadguy` code never runs.

## Settings
None.

## Player preferences
None.

## Hooks
- `battle-victory`: registered but unused.

## Database & files
None.

## Notes
- Dead code: the scaling sits in a `buffbadguy` case that is never hooked.
- Even if hooked, the formula above 1500 DKs (`0.5 + max(0, 1600-dks) * 0.02`) gives values above 1 (for example 2.48 at 1501 DKs), so it would make creatures stronger, not weaker.
- Uses undefined `$boost` and `$creature` in debug/output lines.
