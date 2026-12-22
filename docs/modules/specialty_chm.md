# Specialty - Chaos Master

`classic-lotgd/specialty_CHM.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Admin Prince Setain Lornona Arthia - Built with Module Builder by Lonny Luberts
**Requires:** None
**Source:** Specialties__specialityChaos0.zip from dragonprime-reborn.ca

## Summary
A player specialty (chosen at new day) with four combat skills themed on soul/elemental power. Generated with Lonny Luberts' Module Builder; it has the template's bugs and uses the plain number "7" as its specialty code.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The core accepts only the bundled Dark Arts, Mystical Powers and Thieving Skills (`DA`, `MP`, `TS`), and this module would add `7` as a fourth. Nobody is ever offered it (`specialty_onboarding.php:14,98,111`), combat refuses its abilities (`specialty_combat.php:21-24`), and a player who held it would fail the new-day check (`newday_daily.php:96-97`).

## What it does
- Available at specialty choice for players with at least `mindk` dragon kills (default 10). Choosing it charges `cost` lodge points (default 0).
- Standard specialty mechanics: skill levels from `incrementspecialty` (a use point every 3 levels), daily uses = skill/3 (+1 for own specialty, with the "specialtybonus" message), reset at dragon kill.
- Fight skills (cost in uses):
  - **Flame Fists** (1): 15 rounds, attack x1.5, defense x1.2, damage shield 0.25, minions.
  - **Rock Armor** (2): 15 rounds, attack x0.8, defense x2, damage shield 0.5.
  - **Absorb** (3): 15 rounds, regenerates level + 10 HP per round, with minions.
  - **Unleash** (5): 1 round, attack x3, defense x0.8, damage shield 0.5, extra minions, and "regen" of level - 60 (i.e. it damages the player).
- Using a skill without enough uses applies a 1-round "skill failed" buff.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 10 |
| cost | Lodge points needed | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Chaos Master | 0 |
| uses | Uses allowed | 0 |

## Hooks
- `apply-specialties`: applies the skill buffs.
- `castlelib`, `castlelibbook`: lonnycastle library book (broken, see Notes).
- `choose-specialty`, `set-specialty`: selection and point charge.
- `dragonkill`: resets skill and uses.
- `fightnav-specialties`: skill navs in fights.
- `incrementspecialty`, `newday`: skill levels and daily uses.
- `pointsdesc`: lodge description.
- `specialtycolor`, `specialtymodules`, `specialtynames`: registration.

## Database & files
Uninstall runs `UPDATE accounts SET specialty='' WHERE specialty='7'`.

## Notes
- The specialty code is the bare number `7` and the buff names are `70`-`75`; another Module Builder specialty using the same number would collide.
- Several minion buffs (Flame Fists, Absorb, Unleash) set `minioncount` but no min/max damage, so the minions do nothing.
- Skill texts have typos ("Your fits become flames", "Rock Aromor", "Abosrb").
- **Bug:** the `pointsdesc` handler calls `output($format, $str, true)` even when `cost` is 0, with `$format`/`$str` undefined, producing warnings and stray output on the Lodge points page.
- `choose-specialty` only checks `mindk`; it does not check that the player has `cost` donation points, but `set-specialty` still adds `cost` to `donationspent`, so lodge points can go negative when `cost` > 0. Conversely `specialtynames` lists the specialty for anyone with enough points even below `mindk`.
- The lonnycastle library integration is broken: the book link uses `op69=<spec>` but the reading code checks `op69 == "tactics"`, so the book can never be read. If it could, it would take 3 turns without checking the player has them.
- There is no level-4 skill; a player with exactly 4 uses only sees levels 1-3.
- Uninstall clears the specialty from all accounts that have it.
