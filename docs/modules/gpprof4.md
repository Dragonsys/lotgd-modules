# GP Profession Module -- Prof. 4

`classic-lotgd/gpprof4.php` · **Category:** Profession · **Version:** v0.9.8 · **Author:** Derek
**Requires:** None (but needs the shared files `modules/lib/gphook.php`, `modules/lib/gprun.php` and `modules/lib/gpfunc.php`)
**Source:** GPProfessions.zip from dragonprime-reborn.ca

## Summary
A blank, fully admin-configured "gathering and production" profession: players gather raw materials, refine them, and craft weapons or armor (1–15 attack/defense) they can wear or sell. Prof. 4 ships with every name empty, so nothing useful appears until you fill in the settings. It is one of five identical blank copies (gpprof1–gpprof5) plus the preset gpmining, gpskinning and gpwoodcutting from the same pack.

## Resurrection compatibility
**Not planned for conversion.** Identical to `gpprof1` apart from its name (a fourth profession slot); only `gpprof1` will be converted.

## What it does
All logic lives in the shared `modules/lib/gphook.php` (hooks) and `modules/lib/gprun.php` (pages); this file only holds settings and prefs. Every page uses the names you configure (`gathername`, `minename`, `raw2bar`, `bar2item`, etc.).

- **Gathering place** (`gathername`): a forest "Walk To" link, or a village link (in every village or only in `queryloc`) when `queryinvillage` is on. Players below `enterlevel` (default 2) are turned away; players above `maxlevel` (default 14) see `maxmessage`.
  - Lists each raw material (`metal1`–`metal10`) whose profession level requirement the player meets. Each gather gives +1 of that material and profession exp of 2 x the material's level requirement.
  - Limited to `numberdaily` gathers per day (default 10). If `useturns` is off, each gather also costs one forest fight (with no check that the player has any left).
- **Guild** (`guildname`, in every village or only `guildloc`; shown in the tavern nav section):
  - **Workshop – refine**: turn raw materials into refined items (`bar1`–`bar10`), each using up to three ingredients in set amounts. Exp = 2 x the refined item's level requirement. If `needed` is on, a failed attempt lists the missing ingredients.
  - **Workshop – craft**: make armor N or weapon N (N = 1–15, giving N defense/attack) from a set number of one refined item. Exp = 2 x the item's level requirement. Then **Wear it** (replaces the current armor/weapon; old one is discarded, value set to the item's shop price) or **Sell it** for 75% of the item's price, which adds one to that item's shop stock. From profession level `namelvl` (default 80; 0 = never) the player can type a custom name for the item before wearing it.
  - **Koga's shop**: buys back the player's current armor/weapon at 75% of its value when they buy a replacement; sells any item with stock > 0 at its configured price. Stock only comes from players selling crafted items (all stocks default to 0).
- Profession level = cube root of exp (level L needs L³ exp). Charstats show level, exp/next-level exp, remaining gathers, and non-zero materials and refined items (each part toggled by a player pref).
- A HoF link ("Warrior Rankings" section) lists the top `hoflist` players by profession level.
- Optional reset of profession exp on dragon kill (`dklevel`); materials and items are kept.

**Install (from the pack readme, `modules/gpmining/readme.txt`):** copy `gpfunc.php`, `gphook.php` and `gprun.php` into `modules/lib/`. In this repo `gphook.php` and `gprun.php` are already in `modules/lib/`, and `gpfunc.php` has been copied there from `modules/gpmining/lib/`, so no manual copy is needed. Then fill in the settings; the readme says not to rename module files to make more professions (use gpprof1–5).

## Settings
About 330 settings, grouped:

| Setting | Description | Default |
|---|---|---|
| useturns | Profession uses its own daily gather count instead of forest fights | Yes |
| numberdaily | Gathers per day | 10 |
| enterlevel | Min character level to enter the gathering place | 2 |
| maxlevel | Max character level allowed to enter | 14 |
| maxmessage | Message shown above max level | Don't you think it's time to kill the dragon? |
| queryinvillage | Gathering place in the village (else the forest) | No |
| queryallvillage | If in village, show in every village | Yes |
| queryloc | Otherwise, which village | game's village name |
| guildallvillage | Guild in every village | Yes |
| guildloc | Otherwise, which village | game's village name |
| hoflist | Players shown in the HoF | 25 |
| dklevel | Reset profession level on dragon kill | No |
| needed | Show missing ingredients when crafting fails | Yes |
| skillname, gathername, metalname, barname, guildname, minename, raw2bar, bar2item | Profession, place, material and verb names used in all text | empty |
| namelvl | Profession level at which players may name items (0 = never) | 80 |
| armorNstock / weaponNstock (N=1–15) | Shop stock of each item | 0 |
| metalN, metalNlvl (N=1–10) | Raw material name (blank hides it) and profession level needed | empty, 1 |
| barN, barNlvl (N=1–10) | Refined item name (blank hides it) and level needed | empty; level 1 (bar4 45, bar5 60) |
| barNmetal1–3, barNammount1–3 | Up to three ingredients (material 1–10) and amounts | material 1, 0 |
| weaponN, weaponNlvl, weaponNbars, weaponNbarammount, weaponNprice (N=1–15) | Weapon with N attack: name, level needed, refined item used, amount, shop price | empty; level 1 then 5, 10 … 70; item 1; amounts 1,2,2 repeating; prices 48 … 10350 |
| armorN, armorNlvl, armorNbars, armorNbarammount, armorNprice (N=1–15) | Armor with N defense, same fields | empty; level 1; item 1; amount 0; prices 48 … 10350 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| miningexp | Profession experience | 1 |
| metal1number … metal10number | Raw materials held | 0 |
| bar1number … bar10number | Refined items held | 0 |
| metalmined | Gathers used today | 0 |
| user_stats | Show level/exp in charstats | Yes |
| user_metals | Show raw materials in charstats | Yes |
| user_bars | Show refined items in charstats | Yes |

## Hooks
- `forest`: gathering-place link when not in the village.
- `village`: gathering-place link (if configured) and guild link.
- `newday`: resets `metalmined`.
- `charstats`: profession stats block.
- `footer-hof`: HoF ranking link.
- `dragonkill`: resets exp if `dklevel` is on.
- `superuser`: registered but not handled.

## Database & files
No tables; the HoF reads `module_userprefs` joined to `accounts`. Shared code: `modules/lib/gphook.php`, `modules/lib/gprun.php`, `modules/lib/gpfunc.php` (copied from `modules/gpmining/lib/`). Readme: `modules/gpmining/readme.txt`.

## Notes
- `gphook.php` and `gprun.php` open with the short tag `<?`; on a server with `short_open_tag` off their code is printed instead of run.
- Buying a weapon checks the player's gold against the **armor** price of the same slot, not the weapon price, so gold can go negative. Armor purchases also allow negative gold, because the check counts the full old-armor value but only 75% is refunded.
- Custom item names come from POST without a length limit or filtering.
- The HoF heading is hardcoded "Highest Mining Level"; "Back to the forest" is shown even when the gathering place is in the village.
- Crafting, buying and selling take the `id` or `item` from the URL without checking stock or level again, and rely on the navigation links.
- Unknown ops show an "Abyss ... Are you a hacker?" page.
