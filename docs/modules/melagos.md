# Melagos the Smith

`classic-lotgd/melagos.php` · **Category:** Village · **Version:** 1.42 · **Author:** Chris Vorndran
**Requires:** None
**Source:** melagos.zip from dragonprime-reborn.ca

## Summary
A village smith who, once per dragon kill, reforges the player's weapon (+1 attack) and/or armor (+1 defense) for a gem fee.

## Resurrection compatibility
**Not planned for conversion.** I chose not to bring the smith over.

## What it does
- Adds "Melagos the Smith" to the market nav of `smithloc` for players with at least `mindk` dragon kills.
- The player can reforge the weapon and the armor once each per dragon kill, each costing `gemcost` gems (default 3).
- Weapon reforge: +1 attack, +1 weapon damage, " +" appended to the weapon name. Armor reforge: +1 defense, +1 armor defense, " +" appended to the armor name.
- With fewer gems than the cost, Melagos refuses.
- On dragon kill the counters reset and the player is told the reforges were lost.

## Settings
| Setting | Description | Default |
|---|---|---|
| gemcost | Cost in gems for Melagos' services | 3 |
| mindk | Minimum DKs before the shop appears | 0 |
| smithloc | Where the smith appears | game village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| armorup | Has armor been upgraded | 0 |
| weaponup | Has weapon been upgraded | 0 |

## Hooks
- `village` – shop link.
- `dragonkilltext` – resets the upgrade flags.
- `changesetting` – follows a village rename.

## Database & files
None.

## Notes
- Buying a new weapon or armor at the core shops removes the bonus (core subtracts the old item's value), but the pref still blocks another reforge until the next dragon kill.
- `get_module_pref("upgraded")` is read in the hook and never used.
