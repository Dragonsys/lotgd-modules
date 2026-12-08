# IItems - Catcher Script

`improbable-island/modules/iitems_catcher.php` · **Category:** IItems · **Version:** 2009-06-14 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs `iitems`; several items need `smoking`, `staminafood`, `worldmapen`, `iitemcrates`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Hard-coded effects for specific IItems that the generic item properties cannot express: ZAP grenade, nicotine gum, one-shot teleporter, energy drink, monster repellent spray, improbability bomb and crate sniffer. Only useful on an Improbable Island setup with those item definitions.

## What it does
Reacts when the player uses an item with one of these IDs:
- **zapgrenade** – enemy attack and defence ×0.1 for 3–7 rounds (ends after the fight).
- **nicotinegum** – resets the `smoking` module's craving timer (`betweensmokes` = 250 − addiction) and reapplies its permanent buff.
- **oneshotteleporter** – removes the item and opens a page listing all valid locations (village plus anything from the `validlocation` hook); the player picks one and is moved there.
- **energydrink** – +5 nutrition in `staminafood`.
- **monsterrepellentspray** – in a fight: enemy attack/defence ×0.4 for 10 rounds. Outside a fight: a permanent buff with enemy attack/defence ×0.8 and worldmapen's `encounterchance` set to 50 for the rest of the day (reset to 100 at new day).
- **improbabilitybomb** – rolls 1–8:
  1. 900–1100 gold
  2. +1 gem (cigarette)
  3. one explosion hit on the enemy for 5 + attack×1 to 5 + attack×3
  4–5. +1 charm
  6. 4 rounds of sparks hitting both the enemy (0–5 ×8) and the player (0–5 ×8)
  7. a "Purple Monster" companion hitting for 5–50 per round until the fight ends
  8. the bomb explodes in the player's face for damage between half current HP and max(2×max HP, 500)
- **cratesniffer** – counts `iitemcrates` crates within 3 squares of the player on the world map.

## Settings
None.

## Player preferences
None.

## Hooks
- `iitems-use-item` – the item effects above.
- `newday` – resets worldmapen `encounterchance` to 100.

## Database & files
None. Reads `iitemcrates`' `crates` setting and worldmapen's `worldXYZ` pref.

## Notes
- The re-roll guards are mismatched: it checks buff `ibomb7a` for roll 7 and `ibomb8` for roll 8, but `ibomb7a` comes from roll 6 and `ibomb8` from roll 7, so they do not prevent stacking as intended.
- Roll 8 has a typo: the second clamp checks `$maxdmg < 200` instead of the minimum, and the result can easily kill the player.
- The teleporter run page decrements an unused `item6number` pref (leftover from an older item system).
- The teleporter's `to` value comes from links the page offered, so forced navigation limits it to valid locations.
