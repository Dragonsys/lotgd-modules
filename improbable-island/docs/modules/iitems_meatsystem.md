# IItems Meat System

`improbable-island/modules/iitems_meatsystem.php` · **Category:** IItems · **Version:** 2009-06-13 · **Author:** Dan Hall AKA CavemanJoe, ImprobableIsland.com
**Requires:** None declared (needs `staminasystem`, `staminafood`, `meatschool`, `worldmapen`, `iitems` and II's core item functions)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets trained players butcher monsters they kill into meat items and cook them for stamina and nutrition. Only active for players who have graduated Meat School (`meatsmith` pref, set by the `meatschool` module).

## What it does
- **After a forest or world-map victory**: if the creature has any meat set (creature prefs `meat1`–`meat3`), its carcass is added to the player's list. Carcasses vanish after more than one further move (`hooks-since-last`), on a new encounter, or at new day.
- **Forest / world map navs** ("MmmeeeEEEaaat"):
  - "Clean the carcass of X" – costs the "Cleaning the Carcass" stamina action. Roll 0–100 against current stamina %: success gives `meat1` Crap Meat (`meat_low`), `meat2` Half-Decent Meat (`meat_medium`) and `meat3` Tasty Meat (`meat_high`); failure turns all of it into Crap Meat.
  - "Devour Carcasses" – Zombie race only, when fullness is below 100: eats all carcasses raw on the spot.
  - "Cook up some meat" – when the player has meat and fullness is below 100.
- **Cooking**: a form for up to 20 bites in total. Rejects more meat than owned, negative numbers, over 20 or zero. Costs the "Cooking" stamina action; failure (same stamina roll) burns the meat. Success per bite:
  - Crap: +1 nutrition, +3 fat, +1 fullness, +1000 stamina
  - Half-Decent: +2 nutrition, +2 fat, +1 fullness, +2000 stamina
  - Tasty: +3 nutrition, +1 fat, +1 fullness, +5000 stamina
  Devouring gives the same per bite.
- **New day**: all meat items rot and are deleted, with a message.
- Level-ups in the two stamina actions are announced.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| carcasses | Array of creature carcasses that can be cleaned | 0 |
| meatsmith | User has graduated Meat School | 0 |
| hooks-since-last | Forest/world-map hooks since last monster killed | 0 |

Creature preferences (prefs-creatures):

| Preference | Description | Default |
|---|---|---|
| meat1 | Portions of Crap Meat for an experienced MeatSmith | 0 |
| meat2 | Portions of Half-Decent Meat | 0 |
| meat3 | Portions of Tasty Meat | 0 |

## Hooks
- `battle-victory` – records carcasses from forest/world fights.
- `creatureencounter` – clears carcasses.
- `forest`, `worldnav` – meat navs and carcass expiry.
- `newday` – rots meat, clears carcasses.

## Database & files
No own tables. Installs stamina actions "Cleaning the Carcass" and "Cooking" (class Meat) in `staminasystem` and removes them on uninstall. Reads `creatures`. Meat items `meat_low`, `meat_medium`, `meat_high` must exist in II's item system.

## Notes
- Uses II core item functions (`give_item`, `has_item`, `has_item_quantity`, `delete_item`, `delete_all_items_of_type`) mixed with the old `iitems_has_item` in the forest hook; both systems must hold the same items for the navs to show correctly.
- The cook page shows undefined variables, so the owned amounts are blank.
- `creatureencounter` and `newday` store a raw array with `set_module_pref` instead of serializing it.
- Cooking amounts are POST values; negative and over-limit values are checked, but fractional input (e.g. 1.5) is not rounded.
- The forest hook checks `meat1`–`meat3` as player prefs, which do not exist (they are creature prefs).
