# GP Profession Module -- Woodcutting

`classic-lotgd/gpwoodcutting.php` · **Category:** Profession · **Version:** v0.9.8 · **Author:** Derek
**Requires:** None (but needs the shared files `modules/lib/gphook.php`, `modules/lib/gprun.php` and `modules/lib/gpfunc.php`)
**Source:** GPProfessions.zip from dragonprime-reborn.ca

## Summary
A preset of the GP gathering and production profession: players chop tree trunks at "The Lumberyard", saw them into logs and fletch bows (1–15 attack) to wear or sell. Same engine as gpprof1–5 and gpmining; only the default settings differ. No armor is defined by default.

## What it does
All logic lives in the shared `modules/lib/gphook.php` (hooks) and `modules/lib/gprun.php` (pages); this file only holds settings and prefs. See [gpprof1](gpprof1.md) for the full flow; in short:

- **The Lumberyard** (forest "Walk To" link by default, or village if `queryinvillage`): character level `enterlevel`–`maxlevel` (2–14) only. "Chop" any trunk the player's profession level allows: +1 trunk, exp = 2 x the trunk's level requirement, up to `numberdaily` (10) per day. If `useturns` is off each chop costs a forest fight.
- **Woodcutting and Fletching Guild** (village): saw trunks into logs, fletch bows, then wield one or sell it for 75% of its price (adds shop stock). Koga's shop sells stocked items and buys the old weapon/armor back at 75%. Item naming from profession level `namelvl` (80).
- Profession level = cube root of exp. Charstats block, HoF ranking, optional reset on dragon kill.

**Preset defaults:**
- Raw materials: Tree Trunk (level 1), Oak (15), Willow (30), Maple (45), Yew (60) Tree Trunks.
- Refined: Log, Oak Log, Willow Log, Maple Log, Yew Log, each from 1 matching trunk (levels 1, 15, 30, 45, 60).
- Weapons: Short, Long and Recurve Bow in each wood (plain logs for 1–3, Oak 4–6, Willow 7–9, Maple 10–12, Yew 13–15); level requirements 1, 5, 10 … 70; 1–2 logs each.
- All armor names are blank, so the armor section is empty.

**Install (from the pack readme, `modules/gpmining/readme.txt`):** copy `gpfunc.php`, `gphook.php` and `gprun.php` into `modules/lib/`. In this repo `gphook.php` and `gprun.php` are already in `modules/lib/`, and `gpfunc.php` has been copied there from `modules/gpmining/lib/`, so no manual copy is needed.

## Settings
Same ~330 settings as [gpprof1](gpprof1.md#settings); defaults that differ:

| Setting | Description | Default |
|---|---|---|
| skillname / gathername / metalname / barname | Profession, place, material names | Woodcutting and Fletching / The Lumberyard / Tree Trunks / Logs |
| guildname / minename / raw2bar / bar2item | Guild name and verbs | Woodcutting and Fletching Guild / Chop / Saw / Fletch |
| metal1–metal5 (+lvl) | Raw materials | trunks as above |
| bar1–bar5 (+lvl, ingredients) | Refined items | logs as above |
| weapon1–weapon15 (+bars) | Weapon items | bows as above |
| armor1–armor15 | Armor names | empty (hidden); levels 1, 5 … 70 and amounts set anyway |

General settings (`useturns` Yes, `numberdaily` 10, `enterlevel` 2, `maxlevel` 14, `hoflist` 25, `namelvl` 80, prices 48 … 10350, all stock 0) are the same as gpprof1.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| miningexp | Profession experience | 1 |
| metal1number … metal10number | Raw materials held | 0 |
| bar1number … bar10number | Refined items held | 0 |
| metalmined | Gathers used today | 0 |
| user_stats / user_metals / user_bars | Show level, materials, refined items in charstats | Yes |

## Hooks
- `forest`, `village`: Lumberyard and guild links.
- `newday`: resets `metalmined`.
- `charstats`: profession stats block.
- `footer-hof`: HoF ranking link.
- `dragonkill`: resets exp if `dklevel` is on.
- `superuser`: registered but not handled.

## Database & files
No tables; the HoF reads `module_userprefs` joined to `accounts`. Shared code in `modules/lib/` (gphook.php, gprun.php; gpfunc.php, copied from `modules/gpmining/lib/`).

## Notes
- Shares all bugs of the GP engine listed in [gpprof1](gpprof1.md#notes): short `<?` tags in the lib files, weapon purchase checked against the armor price, possible negative gold when buying, unfiltered POST item names, hardcoded "Highest Mining Level" HoF title.
- Default name typo: weapon 6 is "Oak Revurve Bow".
- bar4lvl/bar5lvl keep the generic 45/60 defaults, which happen to match Maple/Yew.
