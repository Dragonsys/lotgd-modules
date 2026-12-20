# General Store

`classic-lotgd/generalstore.php` · **Category:** Bkobjects · **Version:** 1.1 · **Author:** Billie Kennedy
**Requires:** None
**Source:** generalstore.zip from dragonprime-reborn.ca

## Summary
An empty village shop framework. On its own it shows only a name and description; item modules (for example `backpack` and `longbeach` in this repo) hook into it to add their buy/sell links.

## Resurrection compatibility
**Not planned for conversion.** A shell module whose add-ons are not converted, so it does nothing alone.

## What it does
- Adds **The General Store** to the market nav of the village `storelocation`.
- The store page shows the store name and the admin-written description, a "Return to Village" link, and empty "Buy Items" / "Sell Items" nav headings, then fires the `generalstore` hook so other modules can add items.
- Nothing can be bought or sold without an add-on module.

## Settings
| Setting | Description | Default |
|---|---|---|
| storename | Name of the store | General Store |
| storelocation | Where the store appears | game's default village name |
| buytype | Type of items the store buys | general |
| selltype | Type of items the store sells | general |
| ownername | Name of the owner | Galdon |
| storedescription | Description of the store | (empty) |

## Player preferences
None.

## Hooks
- `village`: store link.
- `changesetting`: follows a village rename.
- (A `devtest` case exists in the code but that hook is never registered.)

## Database & files
None. Provides the `generalstore` hook used by `backpack.php` and `longbeach.php`.

## Notes
- `buytype`, `selltype` and `ownername` are never used by this module (add-ons may read them).
- The store name and description are passed straight into `output()` as format strings, so a `%` in them can break the text.
