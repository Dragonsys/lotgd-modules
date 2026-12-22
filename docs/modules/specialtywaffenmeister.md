# Specialty - Waffenmeister (Weapon Master)

`classic-lotgd/specialtywaffenmeister.php` · **Category:** Specialties · **Version:** 0.95 · **Author:** Michael Jandke
**Requires:** None (part of the fertigkeiten package)
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
A German weapon-master specialty (code `WM`) from the "Fertigkeiten" package, meant to replace the core Thieving Skills as the basic fighter specialty (since the Fertigkeiten thief now needs Sneaking skill). All text is in German. On PHP 7+ its specialty-choice hook is a fatal error (see Notes).

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The core accepts only `DA`, `MP` and `TS`, and this module would add `WM`. The core turns it away in the new-day check (`lib/newday_daily.php:96-97`), in the specialty choice (`lib/specialty_onboarding.php:13-21`) and in combat (`lib/specialty_combat.php:58-62`).

## What it does
- **Choosing:** offered at new day once the player has `mindk` dragon kills.
- **Fight skills:**
  - Wurfdolch / Throwing dagger (1) – one hit for attack x0.75 to x1.5.
  - Heftiger Angriff / Fierce attack (2) – attack x2, 5 rounds.
  - Kriegsschrei / War cry (3) – enemy attack and defence x0.4, 5 rounds.
  - Gezielter Angriff / Aimed attack (5) – attack x2.5 and an 80% damage shield, 5 rounds.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + `specialtybonus`.
- **Library:** adds a "Waffenmeister" chapter to the `biblio` module's specialty section.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the Waffenmeister is available | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Levels as Waffenmeister | 0 |
| uses | Uses as Waffenmeister | 0 |

## Hooks
Each hook is handled by including `modules/specialtywaffenmeister/specialtywaffenmeister_hooks_<hookname>.php`.
- `biblio-spec` – lore chapter.
- `choose-specialty`, `set-specialty` – offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – code `WM`, colour `` `3 ``.
- `dragonkill` – resets skill/uses.

## Database & files
- Helper folder `modules/specialtywaffenmeister/` holds the install routine and one file per hook.
- Install migrates the old core `accounts.thievery`/`thieveryuses` columns into this module's prefs, drops them, and converts every account with specialty `3` (old core Thieving Skills) to `WM`.
- Uninstall clears `WM`.

## Notes
- **PHP 7+ fatal error:** `specialtywaffenmeister_hooks_choose-specialty.php` uses `break` outside any loop or switch (the switch is not in the included file). PHP 7 rejects this at compile time, so the new-day specialty screen errors out whenever this module is active. Replace the `break` with a nested `if` before using it on a modern PHP.
- The install migration competes with the core `specialtythiefskills` migration for the same `thievery` columns and specialty `3`.
- `effectnodmg` in skill 5 is a misspelled buff key.
