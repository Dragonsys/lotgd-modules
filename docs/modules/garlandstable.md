# Garland's Stables

`classic-lotgd/garlandstable.php` · **Category:** PQcomp · **Version:** 2.12 · **Author:** Lonny Luberts
**Requires:** None
**Source:** garlandstable98.zip from dragonprime-reborn.ca

## Summary
A village stable that sells an ostrich egg mount. Over many game days the egg hatches and grows through four ostrich stages, each a stronger mount. The installer uses `mysql_query()`, so on PHP 7+ the mounts are never created.

## What it does
- Adds **Garland's Stables** to the tavern nav section of the village set by `garlandloc`.
- Garland (random flavour line) sells an **Egg** mount. The price comes from the Egg row in the mounts table (installed at 100000 gold and 10 gems). A current mount is traded in for 2/3 of its gold and gem cost, credited against the price.
- On buying, the egg's age is set to a random 1–10 days.
- **Growth**: each new day while the player's mount is one of the ostrich stages, the age goes up by 1 (it resets to 0 if the player switched to another mount). Stages:
  | Stage | Age needed | Buff | Extra forest fights | Install cost |
  |---|---|---|---|---|
  | Egg | at purchase | defence x1.1, 500 rounds | 0 | 100000 gold, 10 gems |
  | Baby Ostrich | over 40 | attack/defence x1.3, 200 rounds | 2 | 125000 / 12 |
  | Juvenile Ostrich | over 80 | x1.5, 300 rounds | 4 | 150000 / 15 |
  | Adult Ostrich | over 120 | x1.8, 400 rounds | 6 | 175000 / 17 |
  | Mature Ostrich | over 160 | x1.9, 500 rounds | 9 | 200000 / 20 |
- The ostrich mounts are installed inactive (`mountactive=0`), so they are not sold at the normal stables.

## Settings
| Setting | Description | Default |
|---|---|---|
| garlandloc | Where Garland's Stables appears | game's default village name |
| eggid | Egg mount id (set by install) | (none) |
| babyid | Baby Ostrich mount id | (none) |
| juvenileid | Juvenile Ostrich mount id | (none) |
| adultid | Adult Ostrich mount id | (none) |
| matureid | Mature Ostrich mount id | (none) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| garlandstable | Admin/Moderator Access | No |
| eggage | Egg/ostrich age in days | 0 |

## Hooks
- `village`: stable link in the chosen village.
- `newday`: ages the ostrich and upgrades the mount at each threshold (code in `modules/lib/garlandstable_newday.php`).

## Database & files
Inserts five rows into the core `mounts` table on install (`modules/lib/garlandstable_install.php`) and stores their ids in settings; uninstall deletes them by name. Shop page code in `modules/lib/garlandstable.php`. The page prints a credit link to `http://www.pqcomp.com`.

## Notes
- **PHP 7+:** the installer checks for existing mounts with `mysql_query()`, which no longer exists, so install fails with a fatal error and the mounts and id settings are never created.
- `modules/lib/garlandstable.php` starts with the short open tag `<?`, which does not parse when `short_open_tag` is off.
- The shop text hard-codes "100000 gold and 10 gems" even if the Egg mount's price is edited.
- There is no check whether the player already owns an ostrich: buying an egg trades in any current ostrich (a Mature Ostrich trade-in is worth more than the egg, so the player gains gold).
- Uninstall deletes the mounts but leaves players' `hashorse` pointing at the deleted ids.
- The `garlandstable` "Admin/Moderator Access" pref is never used.
- The ostrich buffs (up to x1.9 attack and defence plus 9 forest fights) are far stronger than standard mounts; review balance before enabling.
