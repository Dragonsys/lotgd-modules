# GP Profession Module -- Skinning

`classic-lotgd/gpskinning.php` · **Category:** Profession · **Version:** v0.9.8 · **Author:** Derek
**Requires:** None (but needs the shared files `modules/lib/gphook.php`, `modules/lib/gprun.php` and `modules/lib/gpfunc.php`)
**Source:** GPProfessions.zip from dragonprime-reborn.ca

## Summary
A preset of the GP gathering and production profession: players skin hides at "The Slaughterhouse", tan them into leather and craft leather armor (1–15 defense) to wear or sell. Same engine as gpprof1–5 and gpmining; only the default settings differ. No weapons are defined by default.

## What it does
All logic lives in the shared `modules/lib/gphook.php` (hooks) and `modules/lib/gprun.php` (pages); this file only holds settings and prefs. See [gpprof1](gpprof1.md) for the full flow; in short:

- **The Slaughterhouse** (forest "Walk To" link by default, or village if `queryinvillage`): character level `enterlevel`–`maxlevel` (2–14) only. "Skin" a hide the player's profession level allows: +1 hide, exp = 2 x the material's level requirement, up to `numberdaily` (10) per day. If `useturns` is off each skin costs a forest fight.
- **Skinning and Crafting Guild** (village): tan hides into leather, craft armor, then wear it or sell it for 75% of its price (adds shop stock). Koga's shop sells stocked items and buys the old armor/weapon back at 75%. Item naming from profession level `namelvl` (80).
- Profession level = cube root of exp. Charstats block, HoF ranking, optional reset on dragon kill.

**Preset defaults:**
- Raw materials: Cow Hide (level 1), Dragonhide (level 50).
- Refined: Leather (1 Cow Hide, level 1), Hard Leather (2 Cow Hide, level 25), DragonLeather (1 Dragonhide, level 50).
- Armor 1–5 (Leather Undershirt … Leather Tunic) use Leather, 6–10 (Hard Leather Undershirt … Tunic) use Hard Leather, 11–15 (DragonLeather …) use DragonLeather; level requirements 1, 5, 10 … 70; 1–3 pieces each.
- All weapon names are blank, so the weapons section is empty.

**Install (from the pack readme, `modules/gpmining/readme.txt`):** copy `gpfunc.php`, `gphook.php` and `gprun.php` into `modules/lib/`. In this repo `gphook.php` and `gprun.php` are already in `modules/lib/`, and `gpfunc.php` has been copied there from `modules/gpmining/lib/`, so no manual copy is needed.

## Settings
Same ~330 settings as [gpprof1](gpprof1.md#settings); defaults that differ:

| Setting | Description | Default |
|---|---|---|
| skillname / gathername / metalname / barname | Profession, place, material names | Skinning and Crafting / The Slaughterhouse / Hides / Leather |
| guildname / minename / raw2bar / bar2item | Guild name and verbs | Skinning and Crafting Guild / Skin / Tan / Craft |
| metal1, metal2 (+lvl) | Raw materials | Cow Hide (1), Dragonhide (50) |
| bar1–bar3 (+lvl, ingredients) | Refined items | Leather, Hard Leather, DragonLeather as above |
| armor1–armor15 (+lvl, bars, barammount) | Armor items | Leather/Hard Leather/DragonLeather pieces as above |
| weapon1–weapon15 | Weapon names | empty (hidden) |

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
- `forest`, `village`: Slaughterhouse and guild links.
- `newday`: resets `metalmined`.
- `charstats`: profession stats block.
- `footer-hof`: HoF ranking link.
- `dragonkill`: resets exp if `dklevel` is on.
- `superuser`: registered but not handled.

## Database & files
No tables; the HoF reads `module_userprefs` joined to `accounts`. Shared code in `modules/lib/` (gphook.php, gprun.php; gpfunc.php, copied from `modules/gpmining/lib/`).

## Notes
- Shares all bugs of the GP engine listed in [gpprof1](gpprof1.md#notes): short `<?` tags in the lib files, weapon purchase checked against the armor price, possible negative gold when buying, unfiltered POST item names, hardcoded "Highest Mining Level" HoF title.
- Default name typo: armor 15 is "DragonlLeather Tunic".
- bar6–bar10 have ingredient amounts set but blank names, so they stay hidden.
