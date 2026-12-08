# Requisition Multiplier

`improbable-island/modules/reqmultiplier.php` · **Category:** Improbable · **Version:** 2011-03-23 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A small helper that multiplies the gold (Requisition) monsters drop by a per-player factor for the rest of the day. Other modules raise the factor through a function; it resets at each new day. Stock-compatible.

## What it does
- On every creature encounter, the creature's gold is multiplied by the player's `multiplier` pref (default 1.0).
- At new day (hook priority 0, so early) the multiplier is cleared back to 1.0.
- Other modules call `reqmultiplier_change($new)`; the new value is only stored if it is at least the current one, so multipliers never go down during the day.
- Nothing in this module raises the multiplier itself.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| multiplier | Player's Requisition multiplier | 1.0 |

## Hooks
- `creatureencounter` – scales creature gold.
- `newday` (priority 0) – resets the multiplier.

## Database & files
None.

## Notes
- Useless on its own; it only matters if another module calls `reqmultiplier_change()`.
- The header comment about permanent accounts is copied from another module and does not apply.
