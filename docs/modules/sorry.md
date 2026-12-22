# Sorry

`classic-lotgd/sorry.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None declared (needs the Shinobi Legends inventory module and its item IDs)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A one-off village event the Shinobi Legends owner used to hand out compensation items after server outages. It gives specific inventory item IDs from that server, so it is not usable elsewhere without editing.

## Resurrection compatibility
**Not planned for conversion.** It hands out item IDs that only exist on Shinobi Legends, so it is no use on another server.

## What it does
- Village event, weight 100, while the player has not seen it.
- A "poor looking nin" approaches. **Walk away** ends it (and it can come back). **See what he wants**: "Neji, the server owner" apologises for outages and gives:
  - item 82 (a specialty elixir), and
  - a health elixir by dragon kills: item 85 (0–1 DKs), 86 (2–4), 87 (5–8) or 88 (9+).
- The player is then marked as having seen it.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seen | Seen special today? | 0 |

## Hooks
- Event hook `village` – chance 100 if `seen` is 0.

## Database & files
Uses `modules/inventory/lib/itemhandler.php` (`add_item_by_id`), the shared inventory helper copied from Shinobi Legends.

## Notes
- The `newday` hook that would reset `seen` is commented out in install, so each player gets the gift only once ever, despite the "today" label.
- Item IDs 82 and 85–88 are hard-coded; on another server they will be different items or missing.
- Event navs use `village.php?op=...` directly instead of the passed event link.
