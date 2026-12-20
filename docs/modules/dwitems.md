# Itemssystem for Dwellings

`classic-lotgd/dwitems.php` · **Category:** Dwellings · **Version:** 1.1 · **Author:** Maeher
**Requires:** dwellings 20060724
**Source:** Dwellings__dwitems.zip from dragonprime-reborn.ca

## Summary
A village shop ("Maeher's Household Supply") selling furnishings for player dwellings. Items are shown inside the dwelling and can give a small bonus on new days to anyone who slept there. Admins define the items in an editor.

## What it does
- **Shop**: in the market section of the village set by `location`, for players with at least `mindk` DKs. Lists items whose own DK minimum the player meets; items the player can afford are links. Buying asks which of the player's dwellings (inns excluded) to deliver to, then charges the item's gold and gem cost and adds it to that dwelling.
- **Inside a dwelling**: each item prints its dwelling text (or the plural text with the count). Script items (type 7) with empty dwelling text include `modules/dwitems/items/<name>_dwelling.php`.
- **New day**: if the player logged out inside a dwelling, each item there rolls 1 in `chance`; owning several of the same item raises the odds up to `maxchance`%. On success the item's newday text is shown and `amount` is added to charm, gold, gems, hitpoints, max hitpoints, favor or turns depending on type, or a script `<name>_newday.php` is run.
- **Editor** (Grotto, Edit Users rights): add, edit and delete items (name, type, amount, chance, costs, DK minimum, texts).
- Install creates two sample items: a ming vase (charm +1, 1 in 10, 200 gold + 2 gems, 1 DK) and a pillow (HP +5, 1 in 10, 50 gold).
- The readme (`modules/dwitems/readme.txt`) explains script items; the `modules/dwitems/items/` folder they need is not included.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxchance | Highest chance (%) a user can reach through multiple items | 50 |
| location | Where the shop appears | game's village name |
| mindk | DKs needed to see the shop | 0 |

## Player preferences
None.

## Hooks
- `village` – shop nav.
- `newday` (priority 10) – item effects for dwelling sleepers.
- `dwellings-inside` – item descriptions / script includes.
- `superuser` – editor link.

## Database & files
- Tables `dwitems` (item definitions) and `dwellingsitems` (items per dwelling); uninstall drops both.
- Code in `modules/dwitems/install.php`, `uninstall.php`, `dohook/`, `run/`. A nested `modules/dwitems/dwitems/` archive copy is not used.

## Notes
- **Security:** the purchase confirmation (`run/buy2.php`) takes the item id and target dwelling from hidden POST fields and uses them unescaped in SQL. A player can change them to buy any item (ignoring the DK minimum and without a gold/gem check, so balances go negative), deliver it to any dwelling, or inject SQL.
- The item editor also writes POSTed text into SQL unescaped (superuser input); the edit form has a stray `>` that breaks the DK field.
- The `dwellingsitems` table definition gives the `quantity` column no `name` key, so `synctable` may not create it correctly.
- `install.php` checks `is_module_active('dwinns')` instead of `dwitems` for its install/update message.
