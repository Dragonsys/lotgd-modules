# Buy Attack

`classic-lotgd/buyattack.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (gemdust_wayback)

## Summary
Sells +1 attack for donation points in the Hunter's Lodge, meant to be limited to five per dragon kill. The author's own header comment calls it unbalancing and advises against installing it.

## Resurrection compatibility
**Not planned for conversion.** The author warns it is unbalancing, and the bonus is lost at the next dragon kill.

## What it does
- Lodge nav **Attack Booster Potion (N points)**, N = `attcost` (default 500).
- Confirming spends N donation points and adds 1 to attack. The lodge points list describes the offer.
- After 5 purchases the hunter refuses.
- If the `heidi` module is active, a warning says burning an orange candle removes the boost.
- The attack bonus disappears at the next dragon kill when core recalculates attack.

## Settings
| Setting | Description | Default |
|---|---|---|
| attcost | Cost of one attack point in donation points | 500 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| attcount | Total number bought | 0 |

## Hooks
- `lodge` – purchase nav.
- `pointsdesc` – description in the lodge points list.
- `dragonkill` – meant to reset the counter.

## Database & files
None.

## Notes
- **Bug:** the dragon kill hook calls `set_module_setting("attcount", 0)` instead of `set_module_pref`, so the per-player counter is never reset. Each player can only ever buy 5 in total, not 5 per dragon kill.
- `translate()` is used with a `%s` and then `sprintf` again; harmless.
- An empty `buyattack_runevent()` is defined but no event hook is registered.
