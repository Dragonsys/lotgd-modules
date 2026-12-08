# Hunter's Lodge Health Insurance

`improbable-island/modules/hunterslodge_healthinsurance.php` · **Category:** Lodge Items · **Version:** 2010-09-30 · **Author:** Dan Hall
**Requires:** None declared (needs Improbable Island's core item system and a `hunterslodge_healthinsurance` item)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A Lodge item that gives free full healing at the healer while the player holds the certificate. Small and self-contained, but depends on II's core item functions.

## What it does
- When the healer runs its `healmultiply` hook and the player is not of race "Robot" and has a `hunterslodge_healthinsurance` item, the player is redirected to this module's page.
- A comic scene plays out (the mechanic and his lawyer find the certificate "airtight"), the player is healed to full hitpoints, and `use_item()` is called on the certificate.
- Return nav goes to the Jungle (`forest.php`).
- The flavour text says the certificate lasts one real-world week after first use; whether that holds depends on how the item is defined in II's item system (use counts or expiry), not on this module.

## Settings
None.

## Player preferences
None.

## Hooks
- `healmultiply` – intercepts the healer visit and redirects insured, non-Robot players to the free-healing page.

## Database & files
No tables. Uses II core item functions `has_item()` and `use_item()` (not in this repo).

## Notes
- The `healmultiply` hook exists in stock `healer.php`, so with an item system providing `has_item`/`use_item` this would work on stock core with little change.
- Race "Robot" is an Improbable Island race; Robots are healed by the normal (mechanic) flow instead.
- The run page has no check that the player actually holds the item; it relies on only being reached through the redirect.
