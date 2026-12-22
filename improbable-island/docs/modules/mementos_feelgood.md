# Mementos: Feelgood Attributes

`improbable-island/modules/mementos_feelgood.php` · **Category:** Mementos · **Version:** 2011-03-23 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs the II mementos module and item system)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets a player attach a flattering "attribute" (such as "Witty Wordsmith" or "Gracious Host") to a Memento they designed; anyone carrying copies of that memento from other players gets those attributes listed as "Awesome Things About This Player" on their bio. Purely cosmetic. Needs Improbable Island's mementos module (not in this repo) and item system.

## What it does
- **Memento Forge** (`mementos` hook from the mementos module): for each of the player's memento moulds, adds either "Attribute <name> set" or a link **Apply an Attribute to this Memento**.
- Applying: the player picks one of 76 attributes (name and description list in `mementos_feelgood/attributes.php`), confirms, and the attribute is written to the original mould and every existing copy of it. Once set it cannot be changed through the UI.
- **Bio page**: counts the bio owner's carried items that have an attribute and were authored by someone else, and lists each attribute with its point count and description.

## Settings
None.

## Player preferences
None (data lives in item prefs `memento_feelgood_attribute`).

## Hooks
- `mementos` – adds forge actions per mould.
- `bioinfo` – shows the attribute summary.

## Database & files
Reads `items_prefs` (II item tables). Helper `mementos_feelgood/attributes.php` defines `mementos_feelgood_getattributes()` (the attribute list).

## Notes
- Needs the mementos module (raises `mementos`, provides the forge and `memento_author` / `memento_originalitem` prefs; not included in this repo) and II core item functions (`load_inventory`, `get_item_pref`, `set_item_pref`).
- Attributes are stored by their numeric position in the list, so inserting or reordering entries in `attributes.php` changes the meaning of existing attributes.
- The choose page wraps each link's opening `<a>` in `<strong>` but closes `</strong>` before the link text, producing malformed HTML.
- The confirm steps count on the links to make sure the mould belongs to the player, and `confirmfinal` does not check ownership itself.
