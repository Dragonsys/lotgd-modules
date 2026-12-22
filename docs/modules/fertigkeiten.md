# Fertigkeiten

`classic-lotgd/fertigkeiten.php` · **Category:** General · **Version:** 1.0 · **Author:** Oliver Wellinghoff, Michael Jandke
**Requires:** None
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
Base module of the German "Fertigkeiten" (skills) system. It stores seven skill values per player and handles daily/DK resets; other modules (Platz der Voelker/wettkampf, fluss, bellerophontes, jagd, kutsche and others) read the values and roll skill checks against them. On its own it has no visible content.

## Resurrection compatibility
**Not planned for conversion.** I'm not planning to convert this base module.

## What it does
- Seven skills per player, each from 5 to 95 (stored as prefs): archery (bogen), climbing (klettern), cooking/herbalism (kochen), music and singing (musik), riding (reiten), sneaking and hiding (schleichen), swimming and diving (schwimmen).
- Race bonus/malus: a race named in a `bonus…` setting gets +5 on that skill, one named in a `malus…` setting gets -5 (the +/-5 is hard-coded in lib/fert.php). Other modules can add modifiers via the `fert-mod` hook (e.g. fertitemhaendler). Effective values are capped at 100.
- Skill checks (`probe()` in lib/fert.php): roll 0–100 (sum of two 0–50 rolls, so results cluster around 50); success if skill + modifier - roll >= 0. A roll <= 2.5 is always a critical success and >= 97.5 always a critical failure.
- Skills are raised elsewhere: according to the documentation, by paid training with the instructors in wettkampf.php (Platz der Voelker) when no festival is running. This module only tracks the limits: `steigerung` attempts per day and `dklimit` successful raises per dragon kill.
- On the first new day after a dragon kill (age 1): resets the per-DK raise limit, and each skill at or above `minvergessen` may "forget" 1 point; the chance grows with the value (roll 1..(95-minvergessen) <= value-minvergessen). The player sees a message per lost point.
- Every new day: resets the daily raise attempts.
- On install it calls `init_werte()` for every existing account, and prints a large German licence notice (anyone writing add-on modules for the system is asked to publish them and to email the authors).

Install: the module needs `lib/fert.php`, which ships in `modules/fertigkeiten/lib/fert.php` and must be copied to the game's `lib/` folder (the zip was meant to be unpacked into the game root). The full German documentation is `modules/fertigkeiten/dokumentation.txt`. The `modules/fertigkeiten/modules/bellerophontes/` and `modules/fertigkeiten/modules/wettkampf/` folders are copies of helper files for those separate modules.

## Settings
| Setting | Description | Default |
|---|---|---|
| bonusbogen | Race with archery bonus | Elf |
| bonusklettern | Race with climbing bonus | Dwarf |
| bonuskochen | Race with cooking bonus | Echse |
| bonusmusik | Race with music bonus | Vanthira |
| bonusreiten | Race with riding bonus | Human |
| bonusschleichen | Race with sneaking bonus | Vampir |
| bonusschwimmen | Race with swimming bonus | Troll |
| malusbogen | Race with archery malus | Vanthira |
| malusklettern | Race with climbing malus | Human |
| maluskochen | Race with cooking malus | Vampir |
| malusmusik | Race with music malus | Echse |
| malusreiten | Race with riding malus | Dwarf |
| malusschleichen | Race with sneaking malus | Troll |
| malusschwimmen | Race with swimming malus | Elf |
| steigerung | Raise attempts allowed per day (1–5) | 3 |
| dklimit | Successful raises allowed per DK (5–30) | 15 |
| minvergessen | Skill value from which "forgetting" after a DK can happen (75–95) | 85 |

Race names must match the names used by the race modules.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bogen | Archery (5–95) | 5 |
| klettern | Climbing (5–95) | 5 |
| kochen | Cooking (5–95) | 5 |
| musik | Music and singing (5–95) | 5 |
| reiten | Riding (5–95) | 5 |
| schleichen | Sneaking and hiding (5–95) | 5 |
| schwimmen | Swimming and diving (5–95) | 5 |
| userdklimit | Successful raises left this DK | 15 |
| usersteigerung | Raise attempts left today | 3 |

## Hooks
- `setrace`: for brand-new characters (0 DKs, age < 2) calls `init_werte()`.
- `newday`: DK-limit reset and "forgetting" after a DK; daily attempt reset.

## Database & files
No own tables; reads `module_userprefs`, `module_settings` and `accounts.race` directly in lib/fert.php. Requires `lib/fert.php` (bundled at `modules/fertigkeiten/lib/fert.php`). Provides the `fert-mod` hook (called from lib/fert.php).

## Notes
- lib/fert.php functions: `get_fertigkeit`, `get_mod`, `get_fertigkeiten_array`, `get_mod_array`, `get_grundfertigkeiten_array`, `set_fertigkeit` (clamps to 5–95), `probe`, `init_werte`.
- `init_werte()` only calls `get_module_pref` for each skill; this does not store rows in the database, so players who never raised a skill have no pref rows. The newday "forgetting" loop walks the first `count/2` entries of an array that mixes the stored skill rows with seven message strings, so with missing rows it can reach the message strings and do arithmetic on them (a warning on PHP 7, a TypeError on PHP 8 when the string compares as >= the threshold).
- lib/fert.php puts the `$user` id into SQL unquoted; callers pass internal ids, so this is not player-controlled.
