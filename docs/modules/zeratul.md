# Zeratul's Hideout

`classic-lotgd/zeratul.php` · **Category:** Village · **Version:** 1.2 · **Author:** Chris Vorndran
**Requires:** None
**Source:** zeratul.zip from dragonprime-reborn.ca

## Summary
A StarCraft-themed forest duel plus village shop. Players who beat Zeratul in the forest win coloured crystals; at his hideout they spend crystals (plus gold and gems) to augment their weapon/armour or, with all five crystals, create top-tier equipment or a permanent stat talisman.

## What it does
- **Forest event** (chance 100): Zeratul challenges the player. Declining ends it; accepting leads to a duel against an opponent with 1.3x the player's attack and defense, 1.2x their max HP, level +1 (settings `atk`, `def`, `hp`). Running is not allowed.
  - **Victory**: +5% experience and a random crystal (red, blue, green, white, black); if the player already has that colour they get a gem instead.
  - **Defeat**: the player dies and loses 10% experience; news entry.
  - Players holding all five crystals are sent straight to the hideout instead of fighting.
- **Hideout**: "Zeratul's Hideout" in the market section of the village set by `zeraloc`, visible only to players holding at least one crystal.
  - **Augment armour / weapon** (once each per dragon kill, if `aug` is on): costs one crystal, `auggold` gold (default 5000) and `auggems` gems (default 10) for +1 armour defense or +1 weapon damage.
  - **Create** (needs all five crystals, uses all of them; if `create` is on): costs `cregold` gold (default 10000) and `cregems` gems (default 50).
    - Weapon: "Archon Warp Blade", weapon damage set to 17.
    - Armour: "Dark Templar's Cloak", armour defense set to 17.
    - Accessory: a talisman giving a permanent attack and defense x1.05 buff, applied each new day (also in PvP).
- **Dragon kill**: with chance `chance` (default 20%) all remaining crystals are taken; augment/creation flags are always reset (so the talisman stops after the next DK).

## Settings
| Setting | Description | Default |
|---|---|---|
| aug | Users may augment armour/weapon | 1 |
| auggold | Gold cost to augment | 5000 |
| auggems | Gem cost to augment | 10 |
| create | Users may create equipment | 1 |
| cregold | Gold cost to create | 10000 |
| cregems | Gem cost to create | 50 |
| atk | Zeratul's attack multiplier (0–2) | 1.3 |
| def | Zeratul's defense multiplier (0–2) | 1.3 |
| hp | Zeratul's hitpoint multiplier (0–2) | 1.2 |
| weap | Zeratul's weapon name | Dark Archon Blade |
| chance | Chance to lose all crystals on DK | 20 |
| zeraloc | Village with the hideout | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| augarm / augweap | Armour / weapon augmented this DK | 0 |
| weapon / armor / extra | Created weapon / armour / accessory this DK | 0 |
| red, blue, green, white, black | Holds that crystal | 0 |

## Hooks
- `village`: hideout link for crystal holders.
- `changesetting`: follows a village rename.
- `dragonkilltext`: crystal loss roll and reset of augment/creation flags.
- `newday`: applies the talisman buff.
- Event hook `forest`: chance 100.

## Database & files
No tables. Page code is split into `modules/zeratul/run/case_*.php` (hideout ops), `modules/zeratul/runevent/case_*.php` (forest event steps) and `modules/zeratul/func.php` (shop navs).

## Notes
- **Cost check bug:** augment and create check `gold >= cost || gems >= cost`, so having enough of only one resource passes; the missing one is still subtracted and goes negative (e.g. augmenting with 5000 gold and no gems leaves -10 gems).
- Created gear sets damage/defense to 17 (above the best shop items) but does not change `weaponvalue`/`armorvalue`.
- Page files are chosen with `require_once("modules/zeratul/run/case_$op.php")` from the query `op`; this relies on forced navigation to keep `op` to offered values.
- The event chance is 100 with no daily limit.
