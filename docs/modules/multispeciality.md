# Multiklassen (german)

`classic-lotgd/multispeciality.php` · **Category:** General · **Version:** 0.77 · **Author:** Antic
**Requires:** None
**Source:** Specialties__multispeciality.zip from dragonprime-reborn.ca

## Summary
A database-driven specialty ("class") system: instead of one module per specialty, admins create any number of classes with up to `anw` combat skills each in an in-game editor. Text and the editor are in German. Old code (MyISAM `TYPE=`, `mysql_*`, `each()`) means it will not install or run on current PHP/MySQL without fixes.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Admin-defined specialty classes with their own codes; any non-bundled specialty stops the player's new day. Details: Sets `$session['user']['specialty']` to admin-made class codes (`multispeciality/set-specialty.php:14`, `run.php:198`). Core `lib/newday_daily.php:96-97` `resurrection_newday_validate()` throws "Invalid bundled identity" unless specialty is DA/MP/TS. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Class editor** (grotto "Module Configurations > Klasseneditor", users with the Edit Mounts flag): list of classes with activate / deactivate (deactivating clears that specialty from every player) / test (switch the admin's own class, keeping uses and skill) / edit / delete. Each class has male and female names, a 2-character code (`spec`), colour code, active flag, minimum DKs, donation-point cost, texts for the choice list, the description shown after choosing, and a Lodge points text, plus optional extra text fields (`t4`–`t6`, controlled by `lib`/`aka1`/`aka2`). Each skill has a name, a use cost and a full buff definition (messages, rounds, attack/defense modifiers, regeneration, minions, lifetap, damage shield, enemy modifiers, invulnerable, etc.). Buff values may contain `<field>` or `<module|pref>` placeholders, evaluated with PHP `eval` when the skill is used.
- **Choosing**: on a new day without a specialty, the player sees all active classes they qualify for (DKs, donation points). Race modules can restrict the list through a `choosems` hook. Choosing spends the class's donation-point cost.
- **Fighting**: in fights, every active class with skills the player has enough uses for is listed with its skills, not only the player's own class (race modules can filter with `fightms`). Using a skill applies the buff and subtracts its use cost from that class's points.
- **Progress**: specialty increments raise skill level in the current class; every 3 levels gives an extra daily use. Each new day the current class gets skill/3 + the core specialty bonus uses; other classes the player has levelled get skill/3 uses. A dragon kill wipes all class data for the player.

## Settings
| Setting | Description | Default |
|---|---|---|
| anw | Maximum number of skills per class (4–99) | 4 |
| libn | Label of extra text field 1 | Library |
| lib | Extra text field 1 enabled | 0 |
| aka1n | Label of extra text field "Akademie 1" | Akademie 1 |
| aka1 | Akademie 1 text enabled | 0 |
| aka2n | Label of extra text field "Akademie 2" | Akademie 2 |
| aka2 | Akademie 2 text enabled | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| count | Show user counts in the class editor (admin pref) | 0 |
| name | Class name | (blank) |
| spec | Class short code | (blank) |
| ccode | Class colour code | (blank) |

Per-class skill levels and uses are stored as module object prefs (`objtype` = class code, `objid` = account id).

## Hooks
- `superuser` – editor link.
- `dragonkill` – clears class prefs and object prefs.
- `choose-specialty` – class choice list.
- `set-specialty` – applies the chosen class.
- `specialtycolor`, `specialtymodules`, `specialtynames` – registers the class with core specialty lookups.
- `incrementspecialty` – level up and extra uses.
- `newday` – daily uses.
- `fightnav-specialties` – skill navs in battle.
- `apply-specialties` – applies the chosen skill buff.
- `pointsdesc` – Lodge descriptions for classes with DK or point requirements.

Fires `choosems`, `fightms` and `newdayms` for race modules to restrict classes.

## Database & files
Creates table `speciality` (class definitions; `t1`–`t6` texts, `spec1..N`/`buff1..N`/`uses1..N`), adding columns with `ALTER TABLE` when `anw` or the text options are raised. Deletes from `module_objprefs`. All code is in `modules/multispeciality/` (one file per hook, `install.php`, `run.php` editor).

## Notes
- The `CREATE TABLE` uses `TYPE=MyISAM`, which MySQL 5.5+ rejects, and creates/alters `speciality` without the database table prefix while all queries use `db_prefix('speciality')`.
- PHP compatibility: `mysql_query`/`mysql_error` in the editor (removed in PHP 7), `each()` throughout (removed in PHP 8).
- The `specialtynames` hook reads `char` and `userid` from the URL and puts them into SQL unescaped. That hook fires on bio pages; core `bio.php` overrides forced navigation, so `char` there is attacker-controlled and this is likely an SQL injection point on servers without magic quotes.
- The editor writes POST values into SQL without escaping (admin-only; quotes in texts break saving). Skill buffs are run through `eval()` (admin-entered data).
- Skill navs and choice links pass the class code and skill number in the query string; this relies on forced navigation.
- In `newday.php` the race-restriction loop always `break`s after the first element, so only the first listed class is checked. In `fightnav-specialties.php` the race filter joins `spec != ...` conditions with OR, which matches every class.
- `set-specialty` uses the female name for male players in the page header (swapped), and compares with an undefined `$ppp`.
