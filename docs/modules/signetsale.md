# Signet Sale

`classic-lotgd/signetsale.php` · **Category:** Signet Series · **Version:** 5.22 · **Author:** DaveS, kickme fixes + Aelia HoF
**Requires:** None (the five Signet dungeons require this module)
**Source:** signetseries.zip from dragonprime-reborn.ca

## Summary
The hub of the Signet Series: a map vendor who sells, one at a time, the maps that unlock the five Signet dungeons (signetd1-d5). Players pay in turns, gold and gems up front, because the dungeons give experience without costing forest fights. Also provides the bio "Elemental Signets" page, Hall of Fame pages and the allprefs editor pages.

## What it does
- **Where:** an **Antiquities Cart** in the village market of `mapsaleloc`, or, if `mapmaker` is on and the cartographer/mapmaker module is installed, a **Special Maps** link in that shop. Hidden once the final map is bought. Players with the `super` pref see it everywhere.
- **Buying a map:** the vendor first checks DKs (`dk1`-`dk5`, plus `dksincewin` after a completed series). The price for map N is `costturnN` turns, `costgoldN` gold and `costgemN` gems (defaults 16/12000/16 for the first, 15/10000/15 for the rest). Each can be paid in instalments over several visits through forms; amounts are clamped to what the player has and to what is still owed. When all three are paid, **Collect Your Map** unlocks the next dungeon (and shows its picture if `usepics`). Map N+1 is only offered after the signet from dungeon N is earned.
- If the next dungeon module is not installed, the purchase is recorded and the player is told to come back later.
- **Bio:** an "Elemental Signets" link shows signets earned, completion title (Vanquisher ... Great Mage of the Signets) and, for the owner, the scrolls collected.
- **Hall of Fame:** "Vanquishers" (if signetd5 `frhof` is on) and "Signet Quest Status" (if `usehof`), a per-dungeon progress table.
- **Replay:** if `dksincewin` is 0 or more, after finishing dungeon 5 and enough DKs, all series progress is reset at a dragon kill and the player is mailed that Mierscri has returned.
- **Allprefs editor:** with the allprefseditor module, superusers get a "Signet Sale" page to edit a player's sale progress.

## Settings
| Setting | Description | Default |
|---|---|---|
| mapmaker | Use the cartographer/mapmaker shop as the sale location | 0 |
| mapsaleloc | Village where the Antiquities Cart appears | game's village name |
| usepics | Show a small map picture on purchase | 1 |
| dksincewin | DKs before a completed series can be replayed (-1 = never) | -1 |
| usehof | Use the detailed HoF | 1 |
| pp | Players per HoF page | 25 |
| dk1 / costturn1 / costgold1 / costgem1 | Air map: DKs needed, turns, gold, gems | 0 / 16 / 12000 / 16 |
| dk2 / costturn2 / costgold2 / costgem2 | Earth map | 0 / 15 / 10000 / 15 |
| dk3 / costturn3 / costgold3 / costgem3 | Water map | 0 / 15 / 10000 / 15 |
| dk4 / costturn4 / costgold4 / costgem4 | Fire map | 0 / 15 / 10000 / 15 |
| dk5 / costturn5 / costgold5 / costgem5 | Final map | 0 / 15 / 10000 / 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| super | Superuser access to the Signet Series (sees links everywhere) | 0 |
| hoftemp | HoF calculation value (view only) | empty |
| allprefs | Serialized sale progress: completednum, dksince, dkopenN, paidturnN/paidgoldN/paidgemN, sigmapN, scroll1, incomplete (view only) | empty |

## Hooks
All hook handling is in separate files `modules/signet/dohooksignetsale/<hookname>.php`:
- `village`: Antiquities Cart link.
- `bioinfo`: Elemental Signets link and completion title.
- `footer-hof`: Vanquishers and Signet Quest Status links.
- `dragonkill`: counts DKs since completion and resets the series for replay.
- `footer-cartographer`, `footer-mapmaker` (only hooked if those modules were active at install): Special Maps link.
- `allprefs`, `allprefnavs`: links to this module's allprefs editor page.
- Provides hook `scrolls-signetsale` on the signets page.

## Database & files
Uses `module_userprefs` and `accounts` (HoF). Page code in `modules/signet/signetsale.php`. Images are loaded from `modules/signetimg/`.

## Notes
- **Files:** `signetsale_dohook()` does `require("modules/signet/dohooksignetsale/$hookname.php")`. The series archive shipped those hook files and the dungeon images loose; in this repo they are in place at `modules/signet/dohooksignetsale/` and `modules/signetimg/`.
- **Bug:** the dragonkill handler does `$allprefs['dksince']=$allprefs['dksince']=+1;`, which sets the counter to 1 instead of incrementing it, so replay only ever triggers when `dksincewin` is 0 or 1.
- **Bug:** the allprefs editor uses old pre-5.0 key names (`paidturna`, `airsigmap`, `dkopena`...) that the 5.x code no longer reads, tests `$allprefse['']` for the defaults, and only saves `completednum` and `dksince`; the other fields have no effect.
- The replay formula reads an undeclared setting `dkfinal` (always 0).
- "Signet Quest Status" page links point to `op=hof` instead of `op=hof2`. The replay-mode Vanquishers HoF loads every account's prefs one by one.
- The editor page (`op=superuser`) does not check superuser flags itself; it counts on the links being shown only to editors.
