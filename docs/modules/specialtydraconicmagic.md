# Specialty - Draconic Magic

`classic-lotgd/specialtydraconicmagic.php` · **Category:** Specialties · **Version:** 1.1 · **Author:** Thanatos, Based on Eric Steven's specialtydarkarts
**Requires:** mana 1.0
**Source:** modules.rar (download id 12) from dragonprime-reborn.ca

## Summary
A mana-based specialty (code `DM`) for Thanatos's Mana Core. Instead of fixed skills and daily use points, its spells come from the `skills` table (type "Draconic Magic") that an admin fills with the Skill Editor module; casting costs mana and slowly levels the specialty up.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code DM); core accepts only DA/MP/TS from the bundled modules. Details: (S): code DM is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen ("Emulating Dragons") to players with no specialty and at least `dkreq` dragon kills.
- **Fight nav:** for players with this specialty, lists every row in `skills` whose `type` is "Draconic Magic", whose `manacost` is at most the player's current mana and whose `levelreq` is at most the specialty level. With an empty table (the Mana Core default) nothing is shown.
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
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `DM`, colour `` `1 ``.
- `charstats`, `incrementspecialty`, `battle-victory` – registered but not handled (the charstats code is commented out).

## Database & files
Reads the `skills` table created by the mana module (edited with skilleditor). Reads/writes mana prefs `curmana`. Install copies an old `accounts.draconicmagic` column into this module's `skill` pref if present, drops it, and sets every account with specialty `'1'` to `DM`. Uninstall clears specialty `FA`, not `DM`.

## Notes
- The level-up line calls `get_mdoule_pref()` (typo), which is an undefined function: the first time a player's exp passes `expreq` the fight page dies with a fatal error, and since exp was already saved, every later cast does the same until an admin resets the `exp` pref. The specialty can therefore never level past 0, so only `levelreq` 0 spells are ever usable.
- The install conversion of specialty `'1'` reassigns any players still holding that old code (shared with the other mana specialties, which do the same).
- `apply-specialties` does not check the `skill` parameter, mana or level again; it relies on the nav links. The spell id from the URL is put into SQL unescaped (quoted), which forced navigation keeps safe.
- **Uninstall bug:** it resets players with specialty `FA` (Forbidden Arts) instead of `DM`, so Forbidden Arts players lose their specialty and Draconic Magic players keep a dead code.
- The pref migrated on install is `skill`, which this module never reads.
