# Fruit Orchard Converter

`classic-lotgd/orchardconvert.php` · **Category:** Converter · **Version:** 5.0 · **Author:** DaveS
**Requires:** orchard 1.0
**Source:** orchardxl0.zip from dragonprime-reborn.ca

## Summary
One-time migration tool for upgrading from the old Fruit Orchard (pre-5.0, like the `orchard` 2.0 in this repo) to DaveS's "Orchard XL" 5.x, which stores all player data in a single serialized `allprefs` pref. Install, run once, uninstall. The XL orchard itself is not in this archive.

## Resurrection compatibility
**Not planned for conversion.** It is a one-time migration tool for old installs, and a fresh game has nothing to migrate.

## What it does
1. On **install** it loops over every account, reads the old orchard prefs (seed, found, tree, treegrowth, monster data, and XL-era prefs such as dietreehit, pegstory, bankkey, hadfruittoday...) and stores them serialized in its own `allprefs` pref, plus `user_stat`. It also copies the old orchard's settings into its own settings.
2. The admin then uninstalls the old orchard, copies in the new XL orchard and installs it.
3. In the Grotto under **Converters**, "Convert Fruit Orchard" copies `allprefs`, `user_stat` and all settings from the converter back into the new `orchard` module.
4. Uninstall the converter.

The readme (`modules/orchardconvert/readme.txt`) describes the same steps (its step 3, "view any user's prefs", is not needed because the install code already copies the data). It also lists the 20-seed XL table and notes tie-ins with Lumberyard 5.0+ and Quarry 5.0+.

## Settings
| Setting | Description | Default |
|---|---|---|
| version | XL version marker (view only) | 1 |
| growth | Days for a tree to grow | 10 |
| everyday | Trees grow every day | 0 |
| healfruit | Temp HP per tree level when eating fruit | 7 |
| treesinorchard | Number of tree types (1-20) | 20 |
| lodgeseed | Lodge points for the 19th seed | 25 |
| dryrot | Chance of Fruit Tree Disease in the forest | 10% |
| dryenable | How often FTD can recur | 1x per dragon kill |
| treecare | Turns needed to try saving a diseased tree | 5 |
| treechance | Percent chance the tree dies anyway | 10 |
| orchardloc | Orchard city | capital |
| usehof | Use Hall of Fame | 1 |
| perpage | Trees per HoF page | 25 |

These are only holding values; they are overwritten from the old orchard on install.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized prefs for the new orchard (view only) | (empty) |

`user_stat` is also written although it is not declared.

## Hooks
- `superuser`: "Converters > Convert Fruit Orchard" nav.

## Database & files
No tables. Bundled: `modules/orchardconvert/readme.txt` and 20 tree images in `modules/orchardconvert/orchard/orchardimg/1.gif`-`20.gif` (by eph / ephralon.de; meant for the XL orchard's `modules/orchard/orchardimg/` folder) with `ephpicsreadme.txt`.

## Notes
- Install and the convert step each do several pref reads/writes per account; on a large server this is slow.
- The convert page has no superuser check of its own (relies on the Grotto nav).
- Settings of the old 2.0 orchard that XL does not have (e.g. healfruit, dryrot) are copied as empty values.
