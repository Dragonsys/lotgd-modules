# Clan Buffs

`classic-lotgd/clanbuffs.php` · **Category:** Clan · **Version:** 2.1 · **Author:** Aelia
**Requires:** None
**Source:** Clans__clanbuffs0.zip from dragonprime-reborn.ca

## Summary
Clans pool gems into a "buff bank" and spend them on a shared "Clan Aura" combat buff for all members, upgradable in attack, defence, life drain, damage reflection, regeneration and duration, up to an infinite-duration buff. Includes a Hall of Fame ranking.

## What it does
- **Clan hall** (members, main page): "Clan Buffs".
  - **Deposit Gems**: any member can put gems into the clan's buff bank (a blank or 0 amount deposits all gems carried). Gems cannot be taken back out.
  - **Activate Clan Buff** (`buffaprice`, default 100 gems): shown to every member until the clan aura is active.
  - Once active, the **leader** can activate and upgrade each component, paid from the bank: activation costs `<type>aprice` (150 by default); upgrading to level N costs `<type>base` + N × `<type>inc` (25 + 25N by default; duration 15 + 15N). Maximum levels are set by `max<type>`. When everything else is maxed, **Infinite Duration** (`ultaprice`, default 750) makes the buff permanent.
  - The page shows the clan's "Total Strength" as a percentage of everything that can be bought.
- **Buff**: every new day, each member of a clan with an active aura gets three buffs: "Clan Aura" (attack ×(1 + `eatkbase` + level × `eatkinc`), defence likewise, life drain), a damage-shield buff, and a regeneration buff (`eregen...` × player level per round). Duration is `eroundbase` + duration level × `eroundinc` rounds (default 10 per level), or permanent. PvP and master-fight use are controlled by `allowinpvp`/`allowintrain` (off by default).
- After any purchase every member is flagged and gets the refreshed buff the next time they visit a village, forest or clan hall.
- **Hall of Fame**: "Clan Buffs" ranks clans by total strength with each component's level.
- Turning a component off or changing costs/maximums requires setting `remakecost` to yes so the percentages are recalculated.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowinpvp | Allow clan buffs in PvP | 0 |
| allowintrain | Allow clan buffs in training | 0 |
| allowatk / allowdef / allowdrain / allowthorn / allowregen | Allow that upgrade | 1 |
| allowult | Allow infinite duration after all others | 1 |
| hof | Show HoF page | 1 |
| remakecost | Recalculate the cost array (set after changing costs/options) | 0 |
| costarray | Serialized cost table (view only) | (generated) |
| buffaprice | Cost to activate the buff (gems) | 100 |
| atkaprice, defaprice, drainaprice, thornaprice, regenaprice | Cost to activate each component | 150 |
| atkbase/atkinc, defbase/definc, drainbase/draininc, thornbase/thorninc, regenbase/regeninc | Upgrade cost base / increment | 25 / 25 |
| roundbase / roundinc | Duration upgrade cost base / increment | 15 / 15 |
| ultaprice | Cost of infinite duration | 750 |
| eatkbase / eatkinc | Attack multiplier base / per level | 0 / 0.05 |
| edefbase / edefinc | Defence multiplier base / per level | 0 / 0.05 |
| edrainbase / edraininc | Drain multiplier base / per level | 0 / 0.03 |
| ethornbase / ethorninc | Reflect multiplier base / per level | 0 / 0.03 |
| eregenbase / eregeninc | Regen per player level, base / per level | 0 / 0.1 |
| eroundbase / eroundinc | Rounds base / per level | 0 / 10 |
| maxatk, maxdef, maxdrain, maxthorn, maxregen | Maximum level of each component | 10 |
| maxround | Maximum duration level | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| refreshbuff | Refresh the buff on next village/forest/clan hall visit | 0 |

Clan preferences (`prefs-clans`): `buffactive`, `gems` (buff bank), `atkactive`/`atklevel`, `defactive`/`deflevel`, `drainactive`/`drainlevel`, `thornactive`/`thornlevel`, `regenactive`/`regenlevel`, `roundlevel`, `ultready`, `ultactive`, `totallevel` (percentage). All default to 0.

## Hooks
- `footer-hof`: Hall of Fame link.
- `footer-clan`: "Clan Buffs" link for members.
- `village`, `forest`, `clanhall` (priority 49): apply a pending buff refresh.
- `newday`: applies the clan aura.
- `changesetting`: rebuilds the cost table when `remakecost` is set.

## Database & files
Module objprefs of type `clans`. Helper files: `modules/clanbuffs/clanbuffs.php` (run pages), `modules/clanbuffs/clanbuffs_func.php` (buff, cost and level functions). `modules/clanbuffs/clanbuffs/` is an empty archive folder.

## Notes
- The activate and upgrade steps do not check leader rank or maximum level again; they trust the links from the main page.
- Players who leave a clan keep the current aura until it runs out or the next new day.
- The Hall of Fame reuses `$total` for the coloured percentage string, so the page-count navigation does not work beyond the first page.
- On PHP 8 the "Total Strength" colouring compares a string like "45.5%" with numbers and may pick the wrong colour (cosmetic).
