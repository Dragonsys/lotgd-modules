# Ruin World 1: Advanced Weapons Shop

`classic-lotgd/ruinworld1.php` · **Category:** Forest Specials · **Version:** 5.23 · **Author:** DaveS
**Requires:** None (optional lostruins, allprefseditor)
**Source:** ruinworld10.zip from dragonprime-reborn.ca

## Summary
A forest special (also reachable from the Lost Ruins module) that drops the player into a modern gun shop. They can buy a firearm that gives a big attack buff for the rest of the day at the cost of some defense, and may lose their old weapon and armor.

## What it does
- Forest event with weight `forest` (default 100) for players with at least `mindk` DKs who have not bought a gun today. The event redirects to the module page.
- **Display case:** weapon 1 is always offered; weapons 2–6 only if their gold price is above 0 and the player meets `levelwN` / `dkwN`. Displayed "Dollar" prices are fixed text, not the settings.
- **Buying:** the first visit explains currency. A weapon costs `goldwN` gold, or `gemwN` gems if the player cannot pay gold (and gems > 0). The weapon name replaces the player's weapon and a permanent-for-today buff `gunbuff` applies `atkwN`/`defwN` (defaults from Beretta 1.2/0.97 to AK 47 2.2/0.75).
- **Practice range:** fight an invulnerable-player practice target; rounds taken are compared on per-weapon top-10 boards.
- **Leaving:** if `armolose` is on, the player's armor is replaced by `ndarmor` (default T-Shirt) and its defense removed. If `weaplose` is on, the old weapon is forgotten.
- **Next new day:** the gun is "out of ammo". With `weaplose` the weapon becomes `ndweapon` (default Fists) and its damage is removed from attack; otherwise the old weapon name is restored. The buff is cleared.
- While a gun is owned, MightyE's weapon shop redirects to a refusal page.
- `allowp` lets players return to the case and buy a different gun.
- Superusers get an allprefs editor page via the allprefs editor module.

## Settings
| Setting | Description | Default |
|---|---|---|
| shopname | Shop name | Guns and Amo Store |
| forest | Forest encounter chance | 100 |
| mindk | Minimum DKs | 0 |
| allowp | Allow buying a different weapon | 0 |
| weaplose | Lose old weapon when leaving | 1 |
| ndweapon | Weapon at next new day if lost | Fists |
| armolose | Lose armor when leaving | 1 |
| ndarmor | Armor after leaving if lost | T-Shirt |
| weapon1–6 | Weapon names | Beretta, Colt 45, Shotgun, Rifle, Uzi, AK 47 |
| goldw1–6 | Gold cost (0 disables 2–6) | 100, 300, 500, 850, 1100, 2200 |
| gemw1–6 | Gem cost if no gold (0 disables) | 1–6 |
| levelw2–6 | Minimum level | 3, 5, 7, 9, 12 |
| dkw2–6 | Minimum DKs | 0 |
| atkw1–6 | Attack modifier | 1.2, 1.4, 1.6, 1.8, 2.0, 2.2 |
| defw1–6 | Defense modifier | .97, .95, .93, .91, .85, .75 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized state: oldweapon, hearprice, purchased, weaponbuy, practice, turns, hof1–hof6 | (empty) |

## Hooks
- `newday`: removes the gun, applies weapon loss.
- `footer-weapons`: redirects away from MightyE while a gun is owned.
- `dragonkill`: clears the purchase.
- `allprefs`, `allprefnavs`: editor links.
- Event hook `forest`: `ruinworld1_chance()`.

## Database & files
No tables. Helpers in `modules/ruinworld1/` (`ruinworld1.php`, `_continue`, `_range`, `_top10`, `dohook/*`). Readme `modules/ruinworld1/readme.txt`.

## Notes
- The top-10 boards loop over every account and unserialize its prefs one by one, which is slow on large servers.
- The superuser op does not check superuser rights itself; it depends on the game letting players follow only the links it offered.
- The new-day cleanup calls `apply_buff("gunbuff", array())` instead of `strip_buff`, leaving an empty buff entry.
