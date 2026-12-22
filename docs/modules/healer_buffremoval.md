# Healer removes bad buffs

`classic-lotgd/healer_buffremoval.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lets the healer's hut remove listed harmful buffs (poisons and similar) for gold. The admin lists which buff names count as "bad".

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- At the bottom of the healer page, for each listed buff the player currently has, the healer offers to cure it.
- Cost: `price` × player level gold per buff (default 100 per level). If the player cannot afford it the nav is shown greyed out.
- Choosing a cure takes the gold (never more than the player has) and strips that buff.

## Settings
| Setting | Description | Default |
|---|---|---|
| badbuffs | Buffs to remove, `buffkey-Display name` pairs separated by `;` | `buffname-Poisonname;nextbuffname-Nextname` |
| price | Gold per player level for each removal | 100 |

## Player preferences
None.

## Hooks
- `footer-healer` – lists curable buffs and handles `healer.php?removebuff=N`.

## Database & files
None.

## Notes
- The default `badbuffs` value is only an example; set real buff keys (as used by `apply_buff`) before enabling.
- The display name is split on `-`, so a buff key containing a dash breaks the parsing.
- A global helper function `healer_getbadbuffs()` is declared without the module prefix; it could clash with another module defining the same name.
- The cure step does not check that the buff is still present; it relies on the nav only being offered when it is.
