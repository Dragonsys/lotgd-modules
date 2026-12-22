# Easter Town

`classic-lotgd/eastertown.php` · **Category:** Village · **Version:** 1.1 · **Author:** CortalUX
**Requires:** None (uses the `cities` module for travel)
**Source:** easterpack.zip from dragonprime-reborn.ca

## Summary
Adds an extra village (default "Haystable", "the town of Easter"), based on Shannon Brown's icetown. It is a peaceful country village where several normal facilities are blocked; pair it with Easter Bank.

## Resurrection compatibility
**Not planned for conversion.** This Easter village falls under my decision not to offer holiday or seasonal modules on Resurrection Enhanced.

## What it does
- **Travel**: adds "Go to Haystable" under "More Dangerous Travel" in the cities travel menu, plus a superuser direct link for players with SU_EDIT_USERS.
- **Village**: custom village text, title, clock/calendar lines, nav section names (Shop Street, The Local Brewery, The Donkey Fighter, The Nest, Village Gates) and its own commentary section `village-eastertown`. Blocks the Lodge, weapon shop, PvP, gypsy, core bank, and modules `tynan`, `spookygold`, `caravan`, `clantrees`, `peerpressure`.
- **Weapons flavour**: on entering the village guards "take your weapons"; leaving to the forest, travelling, using worldmap, or breaking into a house (`estbreak`/`breakin`) prints text saying you got them back. This is text only – the weapon is not actually removed.
- **Stables**: replaces the stable texts with "Tanat's Stables" when in this village.
- On uninstall or village rename, players located there are moved / updated.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Easter town | Haystable |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| vg | Village guard text shown? | 0 |
| fg | Forest guard text shown? | 0 |
| tg | Travel guard text shown? | 1 |

## Hooks
- `villagetext` – village description, navs, blocks.
- `footer-forest` – "weapons returned" text.
- `travel` – travel links.
- `validlocation` – registers the village.
- `moderate` – commentary section name.
- `changesetting` – handles village rename.
- `stabletext` – stable texts.
- `footer-runmodule` – weapon text for worldmap / house break-in modules.

## Database & files
No tables; updates `accounts.location`. Readme with Easter Bank (`modules/easterbank/easterpack/readme.txt`).

## Notes
- The code handles `footer-inn` (blocks PvP at the inn) and `stablelocs`, but neither hook is registered in install, so they never run.
- There are two `case "footer-forest"` branches; the second (blocking the dragon and `dragonplace`) is unreachable, so the dragon is not blocked despite the village text.
- Village names are put into SQL unescaped in uninstall/changesetting (admin-supplied values only).
