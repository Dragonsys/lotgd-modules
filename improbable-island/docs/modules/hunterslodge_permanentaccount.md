# Permanent Account (IItemized version)

`improbable-island/modules/hunterslodge_permanentaccount.php` · **Category:** Lodge IItems · **Version:** 2010-09-13 · **Author:** Dan Hall
**Requires:** None declared (needs Improbable Island's core item tables and its `delete_character` hook)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Protects characters that own the `hunterslodge_permanentaccount` Lodge item from being deleted by the inactive-account cleanup. Tiny module, tied to II's item tables.

## What it does
- When II's core calls `delete_character` with a list of account IDs (`$args['ids']`), the module looks up which of those accounts have the `hunterslodge_permanentaccount` item in the `items_player` table and tries to remove them from the list so they are not deleted.
- No player-facing pages; `run()` is empty.

## Settings
None.

## Player preferences
None.

## Hooks
- `delete_character` – filters the list of accounts about to be deleted.

## Database & files
Reads the `items_player` table (II's core item table, not created by this module).

## Notes
- Stock 1.1.x does not call a `delete_character` hook with an `ids` array, and has no `items_player` table, so this does not work on stock core.
- `join($acctids, ",")` uses the old reversed argument order, which was removed in PHP 8.0 (fatal error there).
- `unset($acctids[$row['acctid']])` removes by array key. If `ids` is a plain list (keys 0,1,2…) rather than keyed by account ID, the wrong entries are removed and protected accounts may still be deleted. Verify against the caller before relying on it.
- The account IDs are put into SQL unquoted; they come from core, not from the player.
