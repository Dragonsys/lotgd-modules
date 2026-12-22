# Hara's Bakery

`classic-lotgd/bakery.php` · **Category:** Village · **Version:** 5.2 · **Author:** DaveS
**Requires:** None (jail module optional for the cake; allprefseditor needed for the admin editor)
**Source:** bakery0.zip from dragonprime-reborn.ca

## Summary
A village bakery selling one pastry per day with random, mostly positive effects, plus an expensive "special cake" with a file baked in that can be eaten for a strong buff or smuggled to a jailed player (jail module).

## Resurrection compatibility
**Not planned for conversion.** I won't be converting the bakery.

## What it does
- **Village** (only in `bakeryloc`, follows village renames): "Hara's Bakery" under the market nav.
- **Pastries** (one per day; paying is refused and the visit used up if the player lacks the gold). Each rolls 1–4 (Day Old 1–5):
  - **Eclair** (160): ×1.06 attack buff; ×1.06 defense buff; hit by plaster for up to 10% HP but get double the price back; nothing.
  - **Danish** (200): +1 turn and ×1.05 attack; +2 turns and ×0.97 defense; -1 charm and 20-round ×1.1 attack/defense; refund plus +1 turn and ×1.1 attack.
  - **Croissant** (175): +1 attack -1 charm; +1 gem -1 charm; +3 charm -1 defense; +3 charm +1 turn and a news line.
  - **Tart** (215): -1 turn -1 defense; +1 attack +1 defense +2 turns; nothing; 8-round ×1.2 attack/defense.
  - **Strudel** (230): see Notes (always leaves the player at 1 HP).
  - **Day Old Pastry** (40): +2 turns; -1 turn; +1 charm; 8-round ×0.8 debuff; 10-round ×1.7 attack/defense. A player with less than 40 gold is instead given 1 gem and a small buff.
- **Special Cake** (`cakecost`, default 2000; one per day, costs 1 forest turn to wait for): eat it at once for a 10-round "Iron Fortified" buff (×1.2 attack, ×1.35 defense), or keep it for the jail. An unused cake goes mouldy at the next new day. Trying to buy it without the gold gives a 10-round ×0.95 "Cheapskate" debuff.
- **Jail** (sheriff page of the jail module): "Private Visit With Prisoner", once per day. Without a cake the prisoner just gets a mail. With an uneaten cake: 1 in 5 the file is found and the visitor is jailed; 2 in 5 nothing happens; 2 in 5 the prisoner escapes. The prisoner is mailed in every case.
- **Admin**: an Allprefs Editor page to edit a player's bakery flags, linked from the allprefseditor module and the user editor's module navs.
- The readme (`modules/bakery/readme.txt`) says to uninstall versions below 5.0 before upgrading.

## Settings
| Setting | Description | Default |
|---|---|---|
| eclair | Cost for an Eclair | 160 |
| danish | Cost for a Danish | 200 |
| croissant | Cost for a Croissant | 175 |
| tart | Cost for a Tart | 215 |
| strudel | Cost for a Strudel | 230 |
| dayold | Cost for a Day Old Pastry | 40 |
| cakecost | Cost for Cake with a File | 2000 |
| bakeryloc | Where the bakery appears | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized flags: `pastrytoday`, `caketoday`, `usedcake`, `jailvisittoday` | (empty) |

## Hooks
- `changesetting`: follows village rename.
- `village`: bakery nav.
- `newday`: resets daily flags, discards an unused cake.
- `allprefs`, `allprefnavs`: admin editor navs.
- `sheriff-jail`: jail visit nav.

Hook handlers live in `modules/bakery/dohook/<hookname>.php`; page logic in `modules/bakery/bakery.php` and `bakery_func.php`.

## Database & files
No tables. Reads `module_userprefs` (jail's `injail` pref) and `accounts` for the prisoner list.

## Notes
- **Strudel bug:** the roll is stored in `$eattart` but `$eatstrudel` is tested, so every strudel takes the last branch and sets the player to 1 HP.
- The croissant charges the Danish price.
- The prisoner-list SQL contains a stray `$` and an unprefixed `accounts.level` (line break inside `$accounts`), so it errors (`or die`) and the jail visit list does not load; it also does not filter by module name.
- `op=superuser` saves POSTed prefs for any `userid` without its own superuser check (it counts on the navigation) and requires `modules/allprefseditor.php`, which fails if that module is missing.
- Poor players (under 40 gold) get a free gem from the Day Old option once per day.
- Buying the cake can push forest turns below 0.
