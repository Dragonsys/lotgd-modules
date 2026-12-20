# Collectibles Editor

`classic-lotgd/collecteditor.php` · **Category:** Collectibles · **Version:** 1.1 · **Author:** Dorian and eph
**Requires:** None (used by collectshop and collecthof)
**Source:** collectibles.zip from dragonprime-reborn.ca

## Summary
The admin side of the Collectibles set: it creates the collectibles tables and gives superusers an editor to add, edit and delete the souvenirs sold in the Collectibles Shop.

## What it does
- **Grotto** (superusers with the Edit Mounts flag): "Collectibles Editor".
- Lists collectibles per category (the seven shop names from Collectibles Shop settings, plus "Special", which is never sold and is meant for items handed out by events or quests). Each row shows id, picture, name, gold/gem cost, rarity and required dragon kills, with Edit/Delete links.
- **Add / Edit** form fields: name, category, gold cost, gem cost, dragon kills needed, rarity (1 = common, 100 = rarest), image path (e.g. `images/collect/yourpic.png`) and flavour text.
- **Install** creates the tables and two sample items (Teddybear, Red Apple). Images are expected in `images/collect/`; none are included in this download.
- Provides the `collecteditor` hook on the list page.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: editor nav.

## Database & files
- Tables (created on install, dropped on uninstall): `collect` (the items), `cowner` (which account owns which item), `crare` (items in stock today).
- Editor code in `modules/lib/collecteditor.php`. A copy of both `lib` files is in `modules/collecteditor/collectibles/lib/`.

## Notes
- The CREATE TABLE statements use `TYPE=MyISAM`, which MySQL 5.5+ rejects. On a modern server the tables are not created; change it to `ENGINE=MyISAM` (also in `collectshop_reset`).
- Saving puts all POST fields into SQL unescaped (a quote in a name or description breaks the query). Editor use only.
- `run` does not check superuser flags; it relies on the grotto nav.
- After deleting, it redirects to `op=view` without a category, which produces an SQL error (`collectcat=` with no value).
