# Clan Weapon and Armor

`classic-lotgd/clanwa.php` · **Category:** Clan add-on · **Version:** 1.3 · **Author:** Damien
**Requires:** None
**Source:** Clans__clanwa.zip from dragonprime-reborn.ca

## Summary
A clan blacksmith that sells one-time upgrades for the player's current weapon and armor. Each upgrade gives a daily attack or defense buff until the player changes that item or kills the dragon.

## What it does
- **Clan hall** (members, not applicants): "Clan Weapon and Armor" under Clan Options.
- **Upgrade Weapon / Upgrade Armor**: costs `costperlevel` x level gold (default 250 per level). Each can be bought once; it records the item name.
- **Buff**: on purchase and at every new day while in a clan, "Clan Hardened Weapon" (attack x (1 + `powergain`), default x1.15) and/or "Clan Hardened Armor" (defense x1.15), each lasting 60 rounds. `allowinpvp` and `allowintrain` control whether the buffs work in PvP and master fights.
- Visiting the weapon or armor shop with a different item than the one upgraded removes that upgrade and its buff.
- Dragon kill clears both upgrades.

## Settings
| Setting | Description | Default |
|---|---|---|
| costperlevel | Upgrade price = level x | 250 |
| allowinpvp | Allow upgrades in PvP | 1 |
| allowintrain | Allow upgrades in Training | 1 |
| powergain | Power gain = attack/defense x | 0.15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| weaponupgraded | Weapon upgrade purchased | 0 |
| armorupgraded | Armor upgrade purchased | 0 |
| weapon | Upgraded weapon name | default |
| armor | Upgraded armor name | default |

## Hooks
- `footer-clan`: nav.
- `newday`: applies the buffs.
- `footer-weapons`, `footer-armor`: drop the upgrade if the item changed.
- `dragonkill`: clears upgrades.

## Database & files
None.

## Notes
- Upgrades are kept if the player leaves the clan (the buff simply is not applied while clanless) and come back when they join any clan.
- The item-change check only runs when the player opens the weapon/armor shop; items changed elsewhere (other modules) keep the buff until then.
- On purchase the buff is only applied if the current item differs from the stored name, so rebuying after a dragon kill with an item of the same name skips the buff until the next new day.
