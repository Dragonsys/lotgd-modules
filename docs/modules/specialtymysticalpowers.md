# Specialty - Mystical Powers

`classic-lotgd/specialtymysticalpowers.php` · **Category:** Specialties · **Version:** 1.1 · **Author:** Thanatos, Based on Eric Steven's specialtymysticpowers
**Requires:** mana 1.0
**Source:** mana.zip from dragonprime-reborn.ca

## Summary
A mana-based specialty (code `MP`) for Thanatos's Mana Core. Instead of fixed skills and daily use points, its spells come from the `skills` table (type "Mystical Powers") that an admin fills with the Skill Editor module; casting costs mana and slowly levels the specialty up.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. A second Mystical Powers specialty cannot work next to the bundled one: the core offers and runs only the three bundled specialty modules. It reuses the code `MP`, which gets it past the new-day check (`newday_daily.php:96-97`), but `specialty_onboarding.php:14` maps `MP` to `specialtymysticpower` and nothing else, so this module is never chosen and never runs in combat (`specialty_combat.php:21-24`).

## What it does
- **Choosing:** offered on the new-day specialty screen ("Dabbling in mystical forces") to players with no specialty and at least `dkreq` dragon kills.
- **Fight nav:** for players with this specialty, lists every row in `skills` whose `type` is "Mystical Powers", whose `manacost` is at most the player's current mana and whose `levelreq` is at most the specialty level. With an empty table (the Mana Core default) nothing is shown.
- **Casting:** applies a buff built from the skill row (rounds, messages, attack/defence modifiers, enemy modifiers, minions, lifetap, damage shield, regen), subtracts the mana cost (not below 0) and adds 1 exp.
- **Levelling:** once exp exceeds `expreq` (default 100 casts) the specialty is meant to gain a level and reset exp (see Notes).
- Mana regeneration and maximum mana are handled by the mana module, not here.

## Settings
| Setting | Description | Default |
|---|---|---|
| expreq | Must be used X times to level up? | 100 |
| dkreq | DK Requirement | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| level | Skill Level | 0 |
| exp | Skill Exp | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – lists affordable spells from `skills`.
- `apply-specialties` – applies the spell buff, spends mana, adds exp.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `MP`, colour `` `% ``.
- `charstats`, `incrementspecialty`, `battle-victory` – registered but not handled (the charstats code is commented out).

## Database & files
Reads the `skills` table created by the mana module (edited with skilleditor). Reads/writes mana prefs `curmana`. Install copies an old `accounts.mysticalpowers` column into this module's `skill` pref if present, drops it, and sets every account with specialty `'1'` to `MP`. Uninstall clears specialty `MP`.

## Notes
- The level-up line calls `get_mdoule_pref()` (typo), which is an undefined function: the first time a player's exp passes `expreq` the fight page dies with a fatal error, and since exp was already saved, every later cast does the same until an admin resets the `exp` pref. The specialty can therefore never level past 0, so only `levelreq` 0 spells are ever usable.
- The install conversion of specialty `'1'` reassigns any players still holding that old code (shared with the other mana specialties, which do the same).
- `apply-specialties` does not check the `skill` parameter, mana or level again; it counts on the nav links. The spell id from the URL is put into SQL unescaped (quoted); the game's forced navigation keeps that safe.
- Uses code `MP`, the same as the core Mystical Powers specialty (specialtymysticpower); running both makes the code ambiguous, and uninstalling this one wipes core Mystical Powers players. Buff ids `mp<id>` can also collide with the core `mp1`–`mp5` buffs.
- Passes the buff key `effectmpilmsg` (a search-and-replace typo for `effectfailmsg`), so the fail message is lost.
- The pref migrated on install is `skill`, which this module never reads.
