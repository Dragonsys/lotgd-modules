# City Guards

`classic-lotgd/cityguards.php` · **Category:** Cities · **Version:** 0.0.1 · **Author:** MarcTheSlayer
**Requires:** cityfunds 20080123
**Source:** Cities__cityguards_v0.0.1.zip from dragonprime-reborn.ca

## Summary
An add-on to City Leaders/City Funds: the leader can spend the city treasury to hire guards who intercept every PvP attack in that city. Attackers must fight a guard scaled to their own stats, with jail, alignment and bounty consequences if they win.

## What it does
- **Leader chambers**: shows guard contract status and PvP statistics for the city (attacks and successful attacks since the last reset, or guard wins/losses while guards are hired), plus "Hire City Guards".
- **Guard Agency**: three levels, paid from the city's cityfunds gold and gems:
  - Level 1: `goldcost` gold and `gemscost` gems (defaults 100000 and 20);
  - Level 2: ×3 gold, ×2 gems; Level 3: ×5 gold, ×3 gems.
  - A contract lasts `days` game days (default 10). It cannot be renewed while one is running. When it expires the leader gets a system mail and a news line is posted.
- **PvP**: while a city has guards, the PvP list shows a warning, and attacking anyone there redirects to a guard fight (one PvP fight is used). The guard has the attacker's attack, defence and max HP multiplied by `guardatk`/`guarddef`/`guardhp` (default 1), plus `medium` (0.5) or `high` (1) for level 2/3 guards.
  - **Win**: the player gains experience (`xpgain`% of their experience) and `goldgain`% of gold in hand (boosted for level 2/3), loses `alignment` alignment (if the alignment module is active), and a news line is posted. With the jail module there is a 1 in `jail` chance of being caught and jailed, otherwise their wanted level rises. With the dag module, a bounty of `bounty` × level gold is placed on them from the city treasury (if it can afford it).
  - **Loss**: the player loses `xploss`% experience and all gold in hand, and dies.
- **Bodyguard**: if `bodyguard` is on and the city has no guards, the leader gets a core bodyguard of level `bglevel` when attacked in PvP.
- PvP wins and losses in each city are counted for the statistics.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldcost | Gold cost for low quality guards (medium ×3, high ×5) | 100000 |
| gemscost | Gems cost for low quality guards (medium ×2, high ×3) | 20 |
| days | Game days the guards protect the city | 10 |
| bodyguard | Leaders get bodyguard protection | (off) |
| bglevel | Level of the leader's bodyguard (1–5) | 1 |
| xploss | Percent of experience lost on defeat | 15 |
| xpgain | Percent of experience gained on victory | 10 |
| goldgain | Percent of gold in hand gained on victory | 10 |
| guardatk | Multiplier of player's attack for guard attack | 1 |
| guarddef | Multiplier of player's defence for guard defence | 1 |
| guardhp | Multiplier of player's max HP for guard HP | 1 |
| medium | Added to all multipliers for medium guards | 0.5 |
| high | Added to all multipliers for high guards | 1 |
| alignment | Alignment lost for killing a guard | 5 |
| jail | Chance of being jailed, 1 in X | 5 |
| bounty | Dag bounty, level × X (0 = none) | 500 |

## Player preferences
None.

City preferences (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| guards | Current guard level (0–3) | (none) |
| daysleft | Days left on the contract | (none) |
| allprefscity | Serialized PvP/guard win-loss statistics (view only) | (none) |

## Hooks
- `newday-runonce`: counts down contracts and expires them.
- `pvpmodifytargets`: warning on the PvP list.
- `pvpadjust`: redirects to the guard fight or applies the leader's bodyguard.
- `pvpwin`, `pvploss`: statistics.
- `cityleaders-leader`: status and "Hire City Guards" link.

## Database & files
Module objprefs of type `city`; reads cityfunds and cityleaders objprefs; may insert into the dag module's `bounty` table; sets jail module prefs. Uses `modules/cityprefs/lib.php` and the `cityprefs` table.

## Notes
- After hiring, the statistics reset is written to `$row['cityid']`, which is undefined there, so the reset goes to the wrong object and the city's old statistics remain.
- The hire news line has no `%s` in its format, so the city name is not shown.
- The hire step does not re-check that the player is the leader; it relies on the nav flow from the chambers.
- Guards always intercept: as long as a city has guards, no PvP attack there can reach its target.
