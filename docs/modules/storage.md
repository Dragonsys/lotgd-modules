# Estate Storage

`classic-lotgd/storage.php` · **Category:** House System · **Version:** 1.0 · **Author:** Thanatos
**Requires:** None declared; needs a `house` module and the `trading` module (its item prefs)
**Source:** EstateStorage.zip from dragonprime-reborn.ca

## Summary
Adds a purchasable storage room to a player's house where they can swap a stored weapon/armor and stash trade goods from the trading module. Very buggy; review the notes before enabling.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert the House System or its add-ons; the best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). This one is an add-on for the House System.

## What it does
- When the owner views their own house (`runmodule.php?module=house&lo=house&id=<own acctid>`), a "Buy Storage Room" nav appears (default 150,000 gold and 750 gems). After buying, a "Storage Room" nav appears instead.
- **Store Weapon / Store Armor**: swaps the equipped weapon (or armor) with the one in storage, adjusting attack/defense. The storage starts with "Hands" (damage 1) and "t-shirt" (defense 1).
- **Trade goods**: for each good whose capacity setting is above 0 (all default to 0), deposit and withdraw links move items between the trading module's pack pref and the storage pref. Deposits are capped at the capacity setting; withdrawals are capped at a hardcoded 50 in the pack.
- "Extra turns for owning Store Room" is intended to add turns on new day (see Notes).

## Settings
| Setting | Description | Default |
|---|---|---|
| goldcost | Storage Room gold price | 150000 |
| gemcost | Storage Room gem price | 750 |
| turns | Extra turns for owning Store Room | 0 |
| fox | Fox Pelts capacity | 0 |
| fish | Fish Eyes capacity | 0 |
| worm | Worms capacity | 0 |
| bat | Bat Wings capacity | 0 |
| newt | Eye of Newt capacity | 0 |
| dog | Dog Tail capacity | 0 |
| frog | Frog Legs capacity | 0 |
| wort | Wort capacity | 0 |
| heads | Shrunken Heads capacity | 0 |
| wool | Wool capacity | 0 |
| cloth | Cloth capacity | 0 |
| leather | Leather capacity | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| Storage Room | Does user have Storage Room | 0 |
| c_weapon / c_weapondmg / c_weaponcost | Stored weapon name, damage, value | Hands / 1 / 0 |
| c_armor / c_armordef / c_armorcost | Stored armor name, defense, value | t-shirt / 1 / 0 |
| c_fox, c_fish, c_worm, c_bat, c_newt, c_dog, c_frog, c_wort, c_heads, c_wool, c_cloth, c_leather | Stored count of each trade good | 0 |

## Hooks
- `footer-runmodule` – adds Buy/Storage Room nav on the owner's house page.
- `newday` – intended to add extra turns.

## Database & files
No tables. Reads/writes prefs of the `trading` module (`fox`, `fish`, ... `leather`).

## Notes
- **Item duplication:** withdrawing leather when it all fits resets `c_cloth` to 0 instead of `c_leather`, so stored leather is never removed (infinite leather) and stored cloth is wiped.
- New-day turn bonus never fires: it checks a non-existent pref `turns` for `< 0`.
- Eye of Newt nav checks setting `eye` and links to `deye`/`weye`, which have no handler; Shrunken Heads nav checks `head` instead of `heads`. Both goods are unreachable. The newt deposit page also prints fox counts.
- Storing "Hands" (damage 1) gives a character with bare fists a small free attack bonus; the swap trusts the stored values.
- Uses `$session[user][...]` with unquoted keys throughout: fatal "undefined constant" errors on PHP 8.
- Storage page "Return to Village" goes to the village, not back to the house.
