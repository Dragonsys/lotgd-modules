# Blacksmith

`classic-lotgd/blacksmith.php` · **Category:** Village · **Version:** 1.02 · **Author:** Sigg
**Requires:** None
**Source:** blacksmith0.zip from dragonprime-reborn.ca

## Summary
Replaces the core weapon and armor shops with a blacksmith who gives each player one personally named weapon and armor that improve through kills and gems, in five tiers. Equipment persists across dragon kills.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving the blacksmith as an archived module.

## What it does
- **Blocks** the core `weapons.php` and `armor.php` navs in every village.
- **Village nav** (market section): the shop name (default "Blacksmith's Shoppe") in `bsloc`.
- **First visit**: the player names their weapon and armor (20 characters each in the form) and confirms. They get tier 1 gear at level T1 (shown as e.g. "Short Sword (T1)").
- **Strength**: weapon damage = tier base + weapon level; armor = tier base + armor level. Tier bases default to 1, 7, 13, 19, 25.
- **Upgrades**: after `kills<tier>` monster kills (defaults 25/50/100/200/300) and with `cost<tier>` gems (defaults 2/10/50/250/500), the player can raise the weapon or armor level by 1. The kill counter resets after each upgrade.
- When weapon + armor levels reach 20 (tiers 1–4), the smith offers a new set at the next tier, renamed by the player and starting again at level 1 each. At tier 5 upgrades are unlimited.
- Kills are counted on every battle victory and shown in character stats.
- At each new day the gear's attack/defence and names are re-applied, so they survive dragon kills.
- With `mysticalshop` active, getting new blacksmith gear destroys that module's magic armor/weapon.

## Settings
| Setting | Description | Default |
|---|---|---|
| smith | Name of the blacksmith | Sichae |
| kills1 … kills5 | Kills needed per upgrade, tiers 1–5 | 25, 50, 100, 200, 300 |
| bsname | Name of the shop | Blacksmith's Shoppe |
| bsloc | Village of the shop | game's main village name |
| base1 … base5 | Base strength of tier 1–5 equipment | 1, 7, 13, 19, 25 |
| cost1 … cost5 | Gem cost of an upgrade, tiers 1–5 | 2, 10, 50, 250, 500 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bsid | Current tier | 0 |
| wlvl | Weapon level | 1 |
| alvl | Armor level | 1 |
| wname | Weapon name | Short Sword |
| aname | Armor name | Tunic |
| mks | Monsters killed since last upgrade | 0 |
| tempwname, tempaname | Names awaiting confirmation (hidden) | null |
| finalwname, finalaname | Names with level suffix (hidden) | null |
| kills | Kills needed for current tier (hidden) | 10 |

## Hooks
- `header-village`: blocks the weapon and armor shops.
- `village`: shop nav.
- `newday`: re-applies gear.
- `battle-victory`: counts kills.
- `charstats`: shows kills.

## Database & files
None. Uses `modules/mysticalshop/lib.php` if mysticalshop is active.

## Notes
- The page headings call all tiers "Weapon Upgrades" even though armor can be upgraded too.
- Because the core shops are blocked in every village, players can only get gear in `bsloc`.
