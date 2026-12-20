# Item Drop Module

`classic-lotgd/itemdrop.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Turock
**Requires:** None
**Source:** itemdrop.zip from dragonprime-reborn.ca

## Summary
Creatures killed by veteran players occasionally drop a rare weapon or armour that replaces the player's current one. Each player can find at most one rare weapon and one rare armour per dragon kill.

## What it does
- On every battle victory (any battle type), if the player has more than `weaponmindks` dragon kills and has not yet found a rare weapon this DK, a 1 in `weaponchance` roll gives one of 14 configurable rare weapons (attack 16–19 by default). The same happens independently for armour (`armorchance`, `armormindks`, defense 17–20).
- The found item immediately replaces the equipped weapon/armour (attack/defense adjusted, value set) and a news item is posted.
- On dragon kill the "found" flags are cleared so new rare items can drop again (the core DK resets the gear itself).

## Settings
| Setting | Description | Default |
|---|---|---|
| armorchance | 1 in N chance for armour | 1000 |
| armormindks | Armour drops only above this many DKs | 1 |
| weaponchance | 1 in N chance for a weapon (label says "armor") | 1000 |
| weaponmindks | Weapons drop only above this many DKs | 1 |
| armor1 ... armor14 | Rare armour names | Golden Hauberk, Mithril Plate, ... |
| armor1def ... armor14def | Rare armour defense | 17–20 |
| armor1value ... armor14value | Rare armour value | 15000–19500 |
| weapon1 ... weapon14 | Rare weapon names | Shortsword Sting, Sword of Torm, ... |
| weapon1atk ... weapon14atk | Rare weapon attack | 16–19 |
| weapon1value ... weapon14value | Rare weapon value | 16000–22000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| userhasweapon | Found a rare weapon this DK | 0 |
| rareweaponname / rareweaponatk / rareweaponvalue | Details of the found weapon | none / 0 / 0 |
| userhasarmor | Found rare armour this DK | 0 |
| rarearmorname / rarearmordef / rarearmorvalue | Details of the found armour | none / 0 / 0 |

## Hooks
- `battle-victory` – drop rolls.
- `dragonkill` – clears the found flags.

## Database & files
None.

## Notes
- The drop replaces the current gear even if it is better than the rare item.
- The minimum DK check is "greater than", so with the default 1 a player needs 2 DKs.
- Default armour #5 is named "Mithril Sword".
- Fires on all victory types (not only forest), despite the description.
