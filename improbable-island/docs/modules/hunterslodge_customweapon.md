# Hunter's Lodge: Custom Weapon

`improbable-island/modules/hunterslodge_customweapon.php` · **Category:** Lodge Items · **Version:** 2010-09-13 · **Author:** Dan Hall
**Requires:** None declared (needs Improbable Island's core item system and the `hunterslodge_customweapon` items)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets a player who owns a "Custom Weapon" Lodge item give their weapon a name of their own (up to 25 characters), which then sticks across new days and weapon purchases. Built for Improbable Island's donation-funded Hunter's Lodge; it does not run on stock core without the II item functions.

## What it does
- The module has no nav of its own. Players reach it from the item: the item definitions (`hunterslodge_customweapon`, and a permanent variant `hunterslodge_customweapon_permanent`) are expected to link to `runmodule.php?module=hunterslodge_customweapon&op=change&context=...` (the old in-module item hook is commented out). `context` picks the return link: village, forest (Jungle), world map or the Lodge.
- **change** – form with the current custom name (max 25 characters). Blank means "go back to game-supplied weapon names".
- **confirm** – strips backticks (no colour codes), runs `comment_sanitize()`, cuts to 25 characters and shows a preview.
- **set** – saves the name in the `customweapon` pref and sets `$session['user']['weapon']`. Unless the link carries `free=1` (the permanent version), one `hunterslodge_customweapon` item is deleted.
- On every new day and after buying from the `mysticalshop` module, the saved name overwrites the player's weapon name.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| customweapon | The player's custom weapon name (blank = off) | (empty) |

## Hooks
- `newday` – reapplies the custom weapon name.
- `mysticalshop-buy` – reapplies the name after buying a weapon in the Mystical Shop module.

## Database & files
No tables. Uses II core item functions `has_item()` and `delete_item()` (Improbable Island's own `lib/items` code, not included in this repo).

## Notes
- Needs II's core item system (`has_item`, `delete_item`) and the two item definitions. Apart from that the logic is simple and could be adapted to a stock server by replacing the item check with another payment method.
- The confirmed name is carried to the `set` step in the query string; that is safe only because forced navigation prevents editing the URL.
- If `context` is missing or unknown, `$backlink` is undefined and the return navs are broken.
