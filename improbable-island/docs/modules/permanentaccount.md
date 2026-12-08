# Permanent Account (IItemized version)

`improbable-island/modules/permanentaccount.php` · **Category:** Lodge IItems · **Version:** 2010-08-24 · **Author:** Dan Hall
**Requires:** iitems (Improbable Island item system)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Records that a player has used the Hunter's Lodge "Permanent Account" item. It only sets a flag; whatever stops permanent accounts from expiring lives elsewhere. This is an older copy of `hunterslodge_permanentaccount`, which carries the same name.

## What it does
- When a player uses the IItem `hunterslodge_permanentaccount`, the `purchased` pref is set to 1.
- If the player already has the flag, the item shows "You already have a Permanent Account!" and is not destroyed (`destroyafteruse` = 0), so it is not wasted.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| purchased | Has a Permanent Account been purchased | 0 |

## Hooks
- `iitems-use-item` – sets the flag, or refuses a second use.
- `delete_character` – registered but has no handler.

## Database & files
None of its own.

## Notes
- Depends on Improbable Island's `iitems` module (the `iitems-use-item` hook and its `$args['player']` / `$args['master']` layout) and on the lodge item definition. It cannot work on stock core without iitems.
- Nothing in this module reads `purchased`; account-expiry handling must be in Improbable Island's core or another module.
- `hunterslodge_permanentaccount.php` (version 2010-09-13, same display name) replaces this and does handle `delete_character`; do not enable both.
- `download` is set to the placeholder "fix_this"; the TODO about showing the status in the bio was never done.
