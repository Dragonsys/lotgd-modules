# Fine-Tune Game Balance Adjuster

`improbable-island/modules/finetune.php` · **Category:** Game Balancing · **Version:** 2009-07-10 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Sets a single multiplier for healer prices. Tiny, harmless, and should work on stock core, which offers the `healmultiply` hook in the healer.

## What it does
- When the healer computes prices (`healmultiply`), sets `alterpct` to the `healermultiplier` setting (1.0 = normal price, 2.0 = double).

## Settings
| Setting | Description | Default |
|---|---|---|
| healermultiplier | Multiplier for Healer's Hut prices | 1.0 |

## Player preferences
None.

## Hooks
- `healmultiply`: overrides the price multiplier.

## Database & files
None.

## Notes
- It overwrites `alterpct` rather than multiplying it, so it cancels any change made by another module on the same hook that ran earlier.
- `allowanonymous` is set but `finetune_run()` does nothing.
