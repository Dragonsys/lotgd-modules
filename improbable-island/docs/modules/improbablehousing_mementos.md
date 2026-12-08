# Improbable Housing: Memento Support

`improbable-island/modules/improbablehousing_mementos.php` · **Category:** Housing · **Version:** 2011-03-08 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs improbablehousing, the II memento items and donation points)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A donator feature for Improbable Housing: a player who created "Mementos" (custom gift items) can buy extra text that appears when someone carrying that memento enters a particular dwelling room. Paid for with supporter (donation) points. It only works with improbablehousing and Improbable Island's memento/item system.

## What it does
- **In a dwelling room** (`improbablehousing_interior`): if the player carries items with the pref `memento_dwellingtrigger_<hid>_<rid>`, their texts are shown under the room description (duplicates merged).
- Players with a deadbolt key (level 30) or better for the room get **Donator Features > Memento Effects**.
- **Memento Effects** lists the mementos the player authored (grouped by original item) with any text already set for this room.
- **Set dwelling text**: enter text (colour/format codes allowed), preview it; cost is 1 supporter point per 2 characters (`ceil(length/2)`), from `donation - donationspent`.
- **Buy it** adds the cost to `donationspent` and writes the text pref onto the original memento and every copy of it.

## Settings
None.

## Player preferences
None.

## Hooks
- `improbablehousing_interior` – shows memento texts and the Memento Effects nav.

## Database & files
Reads `items_prefs` (II item tables, not created here). A `purchaselog` insert is built but never run.

## Notes
- Needs improbablehousing, II core item functions (`get_items_with_prefs`, `load_item_prefs`, `get_item_pref(s)`, `set_item_pref`, `previewfield_countup`) and the II mementos system (`memento_author`, `memento_originalitem` item prefs).
- The purchase log query is assigned to `$sql` and then overwritten before it is executed, so purchases are not logged.
- The chosen text is carried to the buy step in the URL (`&text=`), so very long texts may hit URL length limits. The cost is recomputed from it at buy time.
- The buy step does not re-check that the player still has enough points; it relies on the nav only being shown when affordable.
