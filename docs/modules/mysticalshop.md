# Equipment Shop

`classic-lotgd/mysticalshop.php` · **Category:** Equipment Shop · **Version:** 3.813 · **Author:** Eth, enhanced by White Knight
**Requires:** None
**Source:** mysticalshop3813.zip from dragonprime-reborn.ca

## Summary
A large admin-stocked shop selling magical rings, amulets, weapons, armor, cloaks, helmets, gloves, boots and miscellaneous items that permanently change attack, defense, charm, max HP, turns and favor. Includes an item editor, gifts between players, rare (limited-stock) items, a charm discount and an optional donator-only mode.

## Resurrection compatibility
**Not planned for conversion.** A large admin-stocked shop of rings and gear with permanent stat boosts adds little to play, so I'm leaving it out.

## What it does
- **Access**: a nav in the village market section, either in `shoploc` or in every village (`shopall`). With `shopappear` = Village the player needs `dkreq` dragon kills; with `shopappear` = Hunter's Lodge the player must buy a pass in the Lodge for `pointsreq` donation points (permanent).
- **Shopping**: categories are listed if any item's DK requirement is met (weapons/armor hidden for specialty `MN`). Item lists are paged (`shownum` per page) with price, stock ("Many", count, or Sold Out) and optional short descriptions. Preview shows the long description and optionally stats (`showstats`).
- One item per category. Buying applies the item's stat bonuses at once. Weapons and armor replace the player's normal weapon/armor; their damage/defense equals the player's level and rises by 1 each level (`training-victory`). While owning a shop weapon/armor, MightyE's and Pegasus's shops are blocked.
- Turn bonuses are re-granted every new day; favor bonuses are re-granted after each resurrection.
- **Selling** returns 75% of the gold and 25% of the gems (after discount) and removes the bonuses; blocked if removing them would leave attack, defense or max HP at 0 or below.
- **Charm discount** (`discount`): price x (1 - (charm-1)/(charm + `discountnum`/1.34)); about 25% at 100 charm with the default.
- **Gifts** (`givegift`): buy an item for another player found by name search; they must meet the DK requirement, not own that item type and have no pending gift. They get a mail and pick it up in the shop once they reach `giftholdlimit`, or decline it (no refund).
- **Dragon kill**: shop weapon and armor are always lost; other items are lost with `losechance`% each if the matching `lose*` setting is on. Rare items can be returned to stock (`dkreaddrare`). Remaining item bonuses are re-applied after the DK if `restoreAll` (or the player's `restoreIndiv`) says so.
- **Editor** (Grotto "Equipment Editor", needs SU_EDIT_MOUNTS): list/add/edit/preview/delete items. Deleting refunds the full price to every owner and strips the bonuses. Preview shows a charm-discount table.
- Bio page and (optional, `user_display`) stat panel show equipped items.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkreq | DKs needed to visit shop | 1 |
| shopname | Name of the shop | Ye Olde Equipment Shoppe |
| shopkeepname | Name of the shopkeeper | Illyria |
| shopappear | Where is shop available (0 Village, 1 Hunter's Lodge/donators) | 0 |
| shoploc | Town the shop appears in | game's village name |
| shopall | Shop appears everywhere instead | 0 |
| restoreAll | Restore item buffs after DKs for everybody | 1 |
| def_weapon | Custom level 0 weapon name (empty = DB default) | (empty) |
| def_armor | Custom level 0 armor name (empty = DB default) | (empty) |
| losechance | Chance to lose individual item at DK (%) | 20 |
| losering / loseamulet / losehelm / losecloak / loseglove / loseboot / losemisc | Lose that item type after a DK? | 0 |
| dkreaddrare | Return lost rare items to stock | 0 |
| pointsreq | Donation points for the pass | 100 |
| shopdesc | Custom shop description | (empty) |
| displaydesc | Display short item description | 1 |
| showstats | Display item stats in preview | 0 |
| shownum | Items per page | 15 |
| givegift | Allow gift-giving | 1 |
| giftholdlimit | Level needed to pick up gifts (1-15) | 1 |
| discount | Give discount based on charm | 0 |
| discountnum | Discount modifier (higher = smaller discount) | 400 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| pass | Has a Lodge pass | 0 |
| res | Resurrection count when favor was last restored | 0 |
| favor | Wearing a favor item | 0 |
| favoradd | Total favor granted | 0 |
| turnadd | Total turns granted per day | 0 |
| ring/amulet/weapon/armor/cloak/helm/glove/boots/misc | Owns an item of that type | 0 |
| ringid ... miscid (bootid) | Item ID per type | 0 |
| ringname ... miscname (bootname) | Item name per type | None |
| restoreIndiv | Restore item buffs after DKs (1 yes, 0 use global, 2 no) | 0 |
| applyall | Admin: re-apply all item enhancements on save (irreversible) | 0 |
| gifted | Has a pending gift | 0 |
| giftid | ID of gifted item | 0 |
| giftcat | Category of gifted item | 0 |
| user_display | Show equipment in stat panel | 1 |

## Hooks
- `superuser`: Equipment Editor link.
- `village`: shop link; blocks weapons.php / armor.php when owning shop weapon/armor.
- `dragonkill`: item loss and bonus restore.
- `newday`: turn bonus, favor restore after resurrection.
- `lodge`: pass purchase link.
- `pointsdesc`: donation points description line.
- `charstats`: "Equipment Info" stat block.
- `changesetting`: follows village rename; clears cache when `shownum` changes.
- `training-victory`: +1 weapon damage/armor defense on level up.
- `bioinfo`: lists equipped items.
- `validateprefs`: implements the `applyall` pref (direct UPDATE on accounts).

Hooks it provides: `mysticalshop`, `mysticalshop-buy`, `mysticalshop-sell`, `mysticalshop-sell-after`, `mysticalshop-preview`, `mysticalshop-gift`, `mysticalshop-destroyitem`, `mysticalshop-editor`, `mysticalshop-editor-itemsettings`.

## Database & files
- Creates table `magicitems` (id, category, name, description, gold, gems, dk, attack, defense, charm, hitpoints, turns, favor, bigdesc, align, odor, hunger, rare, rarenum). Uninstall deletes each item (refunding owners) and drops the table. Ships with no items; the admin must add them.
- Code split into `modules/mysticalshop/` (getmoduleinfo, install, lib.php, libcoredup.php, dohook/, run/). `changes.txt` is the changelog; upgraders from before 3.8.12 should run `ALTER TABLE magicitems DROP INDEX id`.
- `modules/mysticalshop/mysticalshop_buffs_func.php` belongs to the separate `mysticalshop_buffs` add-on.
- Uses the data cache and scans the cache directory to invalidate files.

## Notes
- **SQL injection**: the gift recipient search (`gift_what/search-done.php`) puts the POSTed `whom` field straight into `LIKE '%...%'`.
- Editor save: on PHP 7+ (`mysql_real_escape_string` missing) the fallback branch escapes `$postname` etc. but the query uses `$name`, `$describe`, `$bigdesc`, which are then undefined, so items are saved with empty name and descriptions.
- The editor (`op=editor`) does not check superuser rights again; it trusts the nav that leads to it.
- Purchase and gift pages do not re-check price, stock or ownership; they rely on the preview/search page having checked them.
- Gift purchases do not reduce rare stock until pickup, so a sold-out rare item can still be over-issued via pending gifts.
- Item stat columns are `varchar(11)`; `align`, `odor` and `hunger` columns exist but are unused here.
