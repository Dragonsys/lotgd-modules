# Clans HoF

`classic-lotgd/clanhof.php` · **Category:** Clan · **Version:** 1.2 · **Author:** Kalazaar
**Requires:** clanpyramid (no version given)
**Source:** Clans__clanpyramid.zip from dragonprime-reborn.ca

## Summary
Hall of Fame pages for the Clan Pyramid module: clan points per clan, pyramid kills per player and clan points earned per player, both server-wide and for the player's own clan. It also stores the per-player kill and point counters that clanpyramid writes.

## What it does
- **Hall of Fame**: "Clan Points" and "Player Points" under Clan Rankings, "Pyramid Kills" under Warrior Rankings.
- **Clan hall** (footer of every clan page): "Pyramid Kills", "Clan Points" and "Player Points" for the player's own clan.
- Each page shows the top `list` entries (default 25) with the player's own row or clan highlighted.
  - Clan Points: clanpyramid's `clanwins` clan objpref.
  - Pyramid Kills: this module's `kills` pref.
  - Player Points: a `cp` pref read under the module name `clanpyramid`.

## Settings
| Setting | Description | Default |
|---|---|---|
| list | How many entries to show in the HoF | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| kills | Pyramid kills (written by clanpyramid) | (empty) |
| cp | Clan points earned by the player (written by clanpyramid) | (empty) |

## Hooks
- `header-hof`: Clan Points and Player Points links.
- `footer-hof`: Pyramid Kills link.
- `footer-clan`: clan-only versions of the three lists.

## Database & files
Reads `clans`, `accounts`, `module_objprefs` and `module_userprefs`. Helper files in `modules/clanhof/`: `install.php`, one file per list (`clanhof.php`, `clanhofc.php`, `clankillhof.php`, `clankills.php`, `playerhof.php`, `playerhofc.php`) and `dohook/` files for the three hooks.

## Notes
- **Player Points is always empty:** clanpyramid stores `cp` under the module name `clanhof`, but the Player Points pages query `modulename = 'clanpyramid'`.
- `clanhof_install()` includes `install.php` but does not return its result, so the install function returns nothing; on core versions that check the return value the install may be reported as failed (the hooks are still registered).
- The clan-page links are added on every clan page, including for players without a clan, where the "own clan" lists show clanless players.
