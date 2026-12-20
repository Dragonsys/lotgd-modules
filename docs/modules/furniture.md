# Furniture Store

`classic-lotgd/furniture.php` · **Category:** Dwellings · **Version:** 5.06 · **Author:** DaveS
**Requires:** dwellings (Dwellings by Sixf00t4)
**Source:** furniture1.zip from dragonprime-reborn.ca

## Summary
A shop in the Dwellings hamlet that sells chairs, tables and beds for player dwellings. Anyone inside a furnished dwelling can use each piece once a day for a small random bonus (gold, turns, charm); overuse and bad luck stress the furniture until it breaks and must be re-bought. Optional custom furniture comes from the separate Jobs (wood shop) module.

## What it does
- **Store**: in the dwellings hamlet under "Dwellings Stores", visible once the player has `dkenter` dragon kills (default 10). The owner shows which dwelling types can hold chairs/tables/beds, then lists the player's completed dwellings in the current village.
- **Buying**: pick a dwelling to see what it can hold and what it already has. Tables need `dktable` DKs (20) and beds `dkbed` DKs (30).
  - Basic chair 500 gold/1 gem, table 1000/3, bed 2500/7.
  - General and Heirloom pieces are only offered when players with the Jobs module have built custom furniture (read from the `jobs` module's `allprefs` pref). Prices are the setting base plus a small random markup (up to +3% to +20% gold, +0 to +3 gems). Buying one gives it the crafter's custom name, mails the crafter if they opted in, and removes it from the crafter's stock.
  - You cannot buy a piece of equal or lower quality than the one already in place. With `perdk` on, each type can be bought once per dragon kill.
- **Using furniture** (Furniture nav inside any dwelling, owner or visitor): first use of each type per day rolls `e_rand(low,high)` where the range depends on quality (basic 5–26, general 3–28, heirloom 1–30). Results include a few gold, +1 hitpoint, +1 or +2 turns, +2 turns and +1 charm, small gold losses (table/bed), or a stress point (roll 6). The bed's +2 turns result also posts a news line.
- **Repeat use the same day**: about 50% chance to lose a turn, 1-in-200 chance of a big bonus (chair +3 turns but HP set to 1; table +4 turns and a 10-round Bad Banana debuff; bed +5 turns and HP 1), and a stress chance (chair roll >185, table >187, bed >190).
- **Breaking**: when stress reaches the `*stress` setting plus quality minus 1, the piece is removed. If a visitor broke it, the owner gets a "Maintenance Report" system mail.
- Daily uses reset on each player's new day or on the system new day (`resetnd`). Buy-once flags reset on dragon kill. Furniture is wiped when a dwelling is sold.
- Install scans the `dwellingtypes` table and fills `modulename1`–`7`; if there are more types, `modulename8` is set to Yes. Dwelling types added later must be entered by hand (see `modules/furniture/readme.txt`).

## Settings
| Setting | Description | Default |
|---|---|---|
| storename | Name of the store | `QF`qurniture `QS`qtore |
| owner | Store owner name | Douglas |
| resetnd | Reset uses on newday or system newday (0/1) | 0 (Newday) |
| perdk | Allow each piece of furniture only once per DK | No |
| dkenter | DKs needed to enter the store and buy a chair | 10 |
| chairstress | Stresses before the basic chair breaks | 2 |
| bchairgo / bchairge | Basic chair gold / gems | 500 / 1 |
| custchairgo1 / custchairge1 | General chair base gold / gems | 650 / 2 |
| custchairgo2 / custchairge2 | Heirloom chair base gold / gems | 850 / 3 |
| dktable | DKs needed to buy a table | 20 |
| tablestress | Stresses before the basic table breaks | 2 |
| btablego / btablege | Basic table gold / gems | 1000 / 3 |
| custtablego1 / custtablege1 | General table base gold / gems | 1250 / 5 |
| custtablego2 / custtablege2 | Heirloom table base gold / gems | 1500 / 6 |
| dkbed | DKs needed to buy a bed | 30 |
| bedstress | Stresses before the basic bed breaks | 2 |
| bbedgo / bbedge | Basic bed gold / gems | 2500 / 7 |
| custbedgo1 / custbedge1 | General bed base gold / gems | 3000 / 8 |
| custbedgo2 / custbedge2 | Heirloom bed base gold / gems | 3500 / 10 |
| modulename1–7 | Module name of dwelling type 1–7 (filled at install) | (empty) |
| chair1–7, table1–7, bed1–7 | Whether that dwelling type may hold a chair / table / bed | type 1 all yes; type 2 chair+table; type 3 chair only; 4–7 none |
| modulename8 | More than 7 dwelling types installed? | No |
| chair8 / table8 / bed8 | Furniture allowed in additional dwelling types | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| first | Has the player been to the shop before | No |
| usedchair / usedtable / usedbed | Times used today | 0 |
| buychair / buytable / buybed | Bought this DK | No |

Dwelling object prefs (`prefs-dwellings`): `chair`, `table`, `bed` (0 none, 1 basic, 2 general, 3 heirloom), `custchair`, `custtable`, `custbed` (custom names), `chairstress`, `tablestress`, `bedstress`.

## Hooks
- `dwellings`: store link in the hamlet (DK gate).
- `dwellings-inside`: "Use Chair/Table/Bed" navs.
- `dwellings-sold`: clears the dwelling's furniture.
- `newday`: resets daily uses when `resetnd` is 0.
- `newday-runonce`: resets everyone's daily uses via SQL when `resetnd` is 1.
- `dragonkill`: clears the buy-once flags.
- `changesetting`: tracks a village rename for a `furnitureshoploc` setting.

## Database & files
No own tables. Reads `dwellings` and `dwellingtypes`, writes dwelling objprefs, reads/writes the `jobs` module's `allprefs` and `user_stat` prefs. Code split into `modules/furniture/furniture.php` (run), `modules/furniture/furniture_install.php` and one file per hook in `modules/furniture/dohook/`. Readme: `modules/furniture/readme.txt`.

## Notes
- Custom furniture depends on the Jobs module, which is not listed in `requires`; without it only basic furniture appears.
- The "review" page loops `modulename1`–`8` to find the dwelling type; types beyond 7 (the "other dwellings" default, slot 8) never match, so they can never buy furniture even when `chair8`/`table8`/`bed8` are on. The store overview table loops `modulename0`–`7`, so the 7th type is never listed.
- The Heirloom Table check uses `buybed` instead of `buytable` for the once-per-DK rule.
- The "already have this quality" message prints an undefined `$itemid`.
- `changesetting` refers to a `furnitureshoploc` setting that does not exist (dead code).
- The review page loads every account and unserializes its Jobs prefs up to seven times per view; slow on large servers.
- Prices are passed in the buy link's query string; this is safe under forced navigation but means the buy step trusts the offered link rather than recomputing the price.
