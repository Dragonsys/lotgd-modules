# Greet the n00bs

`classic-lotgd/newbiegreeting.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None declared (needs Shinobi Legends' inventory module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows a one-time Shinobi Legends welcome page to brand-new characters before their first new day and gives them a starter pack of items.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: it is a Shinobi Legends welcome page with starter items.

## What it does
- On the first new day of a character with 0 dragon kills that has not seen it yet, it shows a full page, "Welcome new shinobis!". The page has a long introduction to the Naruto-themed setting (villages, ranks, Orochimaru, shops, healing, role-play, rules) and lists the server's turns per day, game-day length, PvP fights per day, start gold and the new-account expiry.
- Gives the items `Kunai` ×2, `Apple`, `Explosive Tag` and `Shuriken` ×2 (by name, via the inventory module), then shows a link to continue to `newday.php`.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| displayed | Has the n00b message been displayed? | No |

## Hooks
- `newday-intercept`: shows the welcome page once. This hook is not fired by standard 1.1.x core; it comes from Shinobi Legends' newday.php.

## Database & files
Uses `modules/inventory/lib/itemhandler.php` (`add_item_by_name`). The item names must exist in the inventory item table.

## Notes
- The text is entirely Shinobi Legends specific (Konoha, Academy Student, Sakura, Shizune) and would need rewriting for another server.
