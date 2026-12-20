# GP Profession Module -- Mining

`classic-lotgd/gpmining.php` · **Category:** Profession · **Version:** v0.9.8 · **Author:** Derek
**Requires:** None (needs the shared GP profession library files, see below)
**Source:** GPProfessions.zip from dragonprime-reborn.ca

## Summary
A gathering-and-crafting profession: players mine ores in a quarry, smelt them into bars and smith bars into weapons and armour (attack/defence 1–15) that they can wear or sell to a shared shop. Profession level rises with use. Almost everything (names, recipes, levels, prices) is configurable. It is the preset "Mining and Smithing" variant of the GP Professions pack; `gpwoodcutting`, `gpskinning` and `gpprof1`–`5` share the same library code.

## What it does
- **The Quarry** (`gathername`): link in the forest (or in the village gate nav if `queryinvillage`). Requires player level `enterlevel` (2) to `maxlevel` (14). Each **Mine <ore>** gives 1 of that ore, uses one of `numberdaily` (10) daily gathering turns (or, if `useturns` is off, one forest turn instead), and grants profession experience of 2 x the ore's required level. Ores unlock by profession level: Tin and Copper (1), Iron (15), Coal (30), Platinum (45), Mithril (60).
- **Mining and Smithing Guild** (`guildname`): link in the tavern nav of every village or of `guildloc`.
  - **Smelt Bars**: recipes of up to three ores. Defaults: Bronze (1 Tin + 1 Copper, level 1), Iron (2 Iron, 15), Steel (1 Iron + 1 Coal, 30), Platinum (1 Platinum + 2 Coal, 45), Mithril (1 Mithril + 4 Coal, 60).
  - **Smith Items**: weapon or armour N (N = 1–15) gives N attack or N defence, needs a number of one bar type and a profession level (1, 5, 10 ... 70). After smithing, **Wear it** (replaces current weapon/armour; value set to the item's shop price) or **Sell it** (75% of its price; the item goes into the guild shop's stock). From profession level `namelvl` (80) the player can name the item.
  - **Buy Items** (Koga's shop): buys any items players have sold, at the configured price. The player's current weapon/armour is traded in at 75% of its value.
- Profession level = integer cube root of profession experience (level 2 at 8 exp, 10 at 1000, 15 at 3375).
- Character stats show profession level, experience, remaining gathering turns, and held ores and bars (each togglable per player).
- **Hall of Fame**: "Warrior Rankings" link listing the top `hoflist` (25) players by profession level.
- Daily gathering count resets at new day; profession experience resets on dragon kill if `dklevel` is on.
- **Install**: the readme (`modules/gpmining/readme.txt`) says to copy `gpfunc.php`, `gphook.php` and `gprun.php` into `modules/lib/`. In this repo `gphook.php` and `gprun.php` are in `modules/lib/`, and `gpfunc.php` has also been copied there from the bundle folder `modules/gpmining/lib/`, so no manual copy is needed.

## Settings
General:
| Setting | Description | Default |
|---|---|---|
| useturns | Use separate profession turns instead of forest fights | Yes |
| numberdaily | Gathering actions per day | 10 |
| enterlevel | Min player level to enter the quarry | 2 |
| maxlevel | Max player level allowed in the quarry | 14 |
| maxmessage | Message shown above max level | Don't you think it's time to kill the dragon? |
| queryinvillage | Quarry appears in the village instead of the forest | No |
| queryallvillage | If in village, appears in every village | Yes |
| queryloc | Otherwise, village where the quarry appears | default village |
| guildallvillage | Guild appears in every village | Yes |
| guildloc | Otherwise, village where the guild appears | default village |
| hoflist | Players shown in the HoF | 25 |
| dklevel | Profession level resets after a DK | No |
| needed | Show required materials when an item cannot be made | Yes |

Text/names: `skillname` (Mining and Smithing), `gathername` (The Quarry), `metalname` (Ores), `barname` (Bars), `guildname` (Mining and Smithing Guild), `minename` (Mine), `raw2bar` (Smelt), `bar2item` (Smith), `namelvl` (profession level to name items, 0 = never; default 80).

Shop stock: `armor1stock`–`armor15stock`, `weapon1stock`–`weapon15stock` (all 0; filled when players sell items).

Materials: `metal1`–`metal10` (names; 1–6 are Tin, Copper, Iron, Coal, Platinum, Mithril Ore, 7–10 blank = hidden) and `metal1lvl`–`metal10lvl` (1, 1, 15, 30, 45, 60, then 1).

Refined items: `bar1`–`bar10` (names; 1–5 Bronze, Iron, Steel, Platinum, Mithril Bar), `barNlvl`, and for each up to three ingredients `barNmetal1-3` / `barNammount1-3` (recipes listed above).

Weapons and armour: `weapon1`–`weapon15` and `armor1`–`armor15` (names from Bronze Sword / Bronze Chainbody up to Mithryl Schimitar / Mithryl Platebody), each with `...lvl` (1, 5, 10, ... 70), `...bars` (bar type), `...barammount` (1 or 2) and `...price` (48 up to 10350 gold, matching core shop prices).

## Player preferences
| Preference | Description | Default |
|---|---|---|
| miningexp | Profession experience | 1 |
| metal1number–metal10number | Raw materials held | 0 |
| bar1number–bar10number | Refined items held | 0 |
| metalmined | Raw materials gathered today | 0 |
| user_stats | Show profession level and exp in stats | Yes |
| user_metals | Show raw materials in stats | Yes |
| user_bars | Show refined items in stats | Yes |

## Hooks
- `forest`: quarry link (when not in village).
- `village`: quarry link (if configured) and guild link.
- `newday`: resets `metalmined`.
- `charstats`: profession stats.
- `footer-hof`: HoF link.
- `dragonkill`: optional experience reset.
- `superuser`: registered but not handled.

## Database & files
No tables; all state in module prefs/settings. Hook code `modules/lib/gphook.php`, page code `modules/lib/gprun.php`, helpers `modules/lib/gpfunc.php` (copied from `modules/gpmining/lib/gpfunc.php`). The library uses `$mostrecentmodule` to build links, so the same files serve all GP profession modules.

## Notes
- `modules/lib/gphook.php` and `modules/lib/gprun.php` start with the short open tag `<?`; they will not parse where `short_open_tag` is off.
- **Bug:** buying a weapon in Koga's shop checks the player's gold against the *armour* price of the same slot, not the weapon price. Gold is also checked against the full trade-in value but only 75% is credited, so gold can go negative.
- With `useturns` off, mining subtracts a forest turn without checking that one is left.
- The custom item name (from `namelvl`) is taken raw from `$_POST['item']` with no length or content check; it becomes the weapon/armour name.
- Item names and ids are carried in link query strings; under forced navigation the player cannot change them, but the wear/sell steps do not re-check that an item was actually smithed.
- Progress is slow by design: 10 gathers a day at 2 exp each means about 20 exp per day early on (level 5 needs 125 exp, level 15 needs 3375).
