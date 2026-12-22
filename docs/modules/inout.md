# The In-and-Out

`classic-lotgd/inout.php` · **Category:** Stores · **Version:** 1.0 (header says 1.1) · **Author:** Gary Hartzell
**Requires:** None declared; meant for the EGW inventory system (`inv` and item modules)
**Source:** lotgd-archivist/logd_modules (from inv1.0.zip)

## Summary
A general store for the "Earth Gone Wrong" inventory system. It is only a shell: the page shows the store name and lets item modules add their own buy navs through a hook.

## Resurrection compatibility
**Not planned for conversion.** It belongs to a rival item system and calls a library that is not included.

## What it does
- Adds "The In-and-Out" (link `runmodule.php?module=inout&store=s1`) to the village fight-nav section.
- The store page shows the store name and fires `store_inout_items`, where item modules (e.g. `item_bottle_water`) add buy links. Then a village return nav.

## Settings
| Setting | Description | Default |
|---|---|---|
| storename | Name of the store | The In-and-Out |
| storedesc | Store description (unused) | A convenience store. |
| clerkname | Clerk's name (unused) | Hubbabubba |
| clerkdesc | Clerk description (unused) | an excitable Neptunian |

## Player preferences
None.

## Hooks
- `village` – store nav.

Provides the hook `store_inout_items` for item modules.

## Database & files
None.

## Notes
- The file starts with an empty line before `<?php`, which is sent as output before headers and can cause "headers already sent" warnings.
- Outputs an undefined `$shoptext`; the description and clerk settings are never used.
