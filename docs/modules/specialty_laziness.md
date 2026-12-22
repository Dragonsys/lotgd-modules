# Specialty - Laziness

`classic-lotgd/specialty_laziness.php` · **Category:** Specialties · **Version:** 1.01 · **Author:** Lonny Luberts - Built with Module Builder by Lonny Luberts
**Requires:** None
**Source:** Specialties__specialty_laziness0.zip from dragonprime-reborn.ca

## Summary
A joke player specialty about doing nothing, with four combat skills (Wait, Con, Daydream, Make Excuses). Generated with Lonny Luberts' Module Builder and shares that template's bugs.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Resurrection recognises only three specialties from the bundled modules, `DA`, `MP` and `TS`, so a new one with the code `lazy` has nowhere to go. It is never offered (`specialty_onboarding.php:14,98,111`), its abilities are refused in combat (`specialty_combat.php:21-24`), and a player holding it fails the check at new day (`newday_daily.php:96-97`).

## What it does
- Available at specialty choice for players with at least `mindk` dragon kills (default 10). Choosing it charges `cost` lodge points (default 0). Specialty code `lazy`.
- Standard specialty mechanics: skill levels from `incrementspecialty` (a use every 3 levels), daily uses = skill/3 (+1 for own specialty), reset at dragon kill.
- Fight skills (cost in uses):
  - **Wait** (1): 2 rounds, defense x1.4, minion damage up to level/2 + 10.
  - **Con** (2): 4 rounds, attack x1.4, damage up to level/2 + 20.
  - **Daydream** (3): 6 rounds, attack and defense x1.5, damage up to level/2 + 25.
  - **Make Excuses** (5): 8 rounds, defense x2, damage up to level/2 + 30.
- Using a skill without enough uses applies a 1-round "skill failed" buff.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 10 |
| cost | Lodge points needed | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Laziness | 0 |
| uses | Uses allowed | 0 |

## Hooks
- `apply-specialties`: applies the skill buffs.
- `castlelib`, `castlelibbook`: lonnycastle library book "How to do Nothing" (broken, see Notes).
- `choose-specialty`, `set-specialty`: selection and point charge.
- `dragonkill`: resets skill and uses.
- `fightnav-specialties`: skill navs in fights.
- `incrementspecialty`, `newday`: skill levels and daily uses.
- `pointsdesc`: lodge description.
- `specialtycolor`, `specialtymodules`, `specialtynames`: registration.

## Database & files
Uninstall runs `UPDATE accounts SET specialty='' WHERE specialty='lazy'`.

## Notes
- The damage buffs set `maxbadguydamage` without `minioncount` or `minbadguydamage`; whether they deal damage depends on core's buff defaults.
- **Bug:** the `pointsdesc` handler calls `output($format, $str, true)` even when `cost` is 0, with `$format`/`$str` undefined, producing warnings and stray output on the Lodge points page.
- `choose-specialty` only checks `mindk`; it does not check that the player has `cost` donation points, but `set-specialty` still adds `cost` to `donationspent`, so lodge points can go negative when `cost` > 0. Conversely `specialtynames` lists the specialty for anyone with enough points even below `mindk`.
- The lonnycastle library integration is broken: the book link uses `op69=<spec>` but the reading code checks `op69 == "tactics"`, so the book can never be read. If it could, it would take 3 turns without checking the player has them.
- There is no level-4 skill; a player with exactly 4 uses only sees levels 1-3.
- Uninstall clears the specialty from all accounts that have it.
