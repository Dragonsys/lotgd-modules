# Warren's Bun Event

`classic-lotgd/warrens_buns.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Warren
**Requires:** None declared (the "Share the food" option needs the Shinobi Legends `inventory` module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A light-hearted forest event: three youngsters tending a crowd of rabbits in a hidden clearing. Most choices give a small buff or reward; attacking them knocks the player's HP down. The clearing has its own chat area.

## What it does
Forest event (weight 50). The clearing page shows a commentary section ("warrens_buns") and five choices:
- **Embrace the fur** – buff "Memory of the Sun": defense ×1.1 and HP regeneration of `level × ln(dragonkills)` per round, 10 rounds.
- **Assist with grooming** – buff "Watchful Companion": defense ×1.3 for 20 rounds.
- **Share the food** – roll 0–100: above 90 gives 1 gem; 51–90 gives 4 "Gold Nugget (Lg)" items; otherwise 2 of them.
- **Reap the spoils** – a giant rabbit guardian knocks you out: HP set to half of current (minimum 10).
- **Leave** – if hurt, healed to full HP; otherwise +1 forest turn.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – weight 50.

## Database & files
- Commentary section `warrens_buns`.
- Uses `modules/inventory/lib/itemhandler.php` (`add_item_by_name("Gold Nugget (Lg)")`); the item must exist in the inventory `item` table.

## Notes
- The regen formula uses `log(dragonkills)`: players with 1 dragon kill get 0 regen, and with 0 dragon kills the value is negative infinity (no useful regen; may produce warnings).
- "Leave" (full heal or a free turn) is the most generous option and is risk-free.
- The item name "Gold Nugget (Lg)" has a space, while `treasure` uses "Gold Nugget(Lg)" without one; only one of them can match an existing item.
- "Reap the spoils" can raise HP to 10 for a player who had fewer.
