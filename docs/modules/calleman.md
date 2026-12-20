# Village Shell Giver

`classic-lotgd/calleman.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None declared (only does anything with `highcity`, `caravan`/`icecaravan`, `crying`, `calletrader`)

## Summary
A random village event: a strange man who hands out free caravan tickets, or calle shells to players wearing the crying lady's tiger tooth bracelet. A companion to the Calle Trader, High City and Ghost Town modules.

## What it does
Event weight is 10 if `highcity` is active, or if `caravan` or `icecaravan` is active with its `canticket` setting on; otherwise 0. When it fires, in order:
1. If caravan tickets are being given out (`caravan` `canticket`) and the player has none, gives a free caravan ticket.
2. Else, the same for `icecaravan`.
3. Else, if the player has the tiger tooth bracelet (`crying` module pref `hasbracelet`), already has any tickets on offer, and `highcity` is active, gives 1 calle shell (adds to the `calletrader` shell count).
4. Otherwise: "NO! You aren't one of them!" and nothing happens.

## Settings
None.

## Player preferences
None (writes prefs owned by `caravan`, `icecaravan` and `calletrader`; reads `crying`).

## Hooks
- Event hook `village` – chance from `calleman_test()` (10 or 0, see above).

## Database & files
None.

## Notes
- No dependencies are declared in `requires`, though the module is inert without the related modules.
- An empty `if (is_module_active("matthias")) {}` block and empty `calleman_dohook`/`calleman_run` are dead code.
