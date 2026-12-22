# Find Ring

`classic-lotgd/findring.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Atrus
**Requires:** None

## Summary
Small special event: the player finds a pearl ring and can put it on for a chance at +1 charm or a small HP loss.

## Resurrection compatibility
**Not planned for conversion.** It is the converted `findpotion` with a ring instead of a potion, using the same event and odds, so `findpotion` is all that's needed.

## What it does
- If the `cities` module is active, this is a travel event (chance 100) and never a forest event; otherwise it is a forest event (chance 100).
- Choose "Pick it up" or "Leave it Alone".
- Picking it up: chance of +1 charm is 2 in (N+1), where N = the larger of 5 and DKs/5 rounded up (so about 33% up to 25 DKs, lower after that). Otherwise the ring burns away and you lose 5% of current HP.

## Settings
None.

## Player preferences
None.

## Hooks
- `travel` (event hook) — chance 100 when `cities` is active.
- `forest` (event hook) — chance 100 when `cities` is not active.

## Database & files
None.
