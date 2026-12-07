# Specialty - Dark Arts

`modules/specialtydarkarts.php` · **Category:** Specialties · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
One of the three core specialties (code `DA`): necromantic powers including a skeleton companion, a voodoo strike, a damage-halving curse and a total disable.

## What it does
- Offered on the new-day specialty choice as "Killing a lot of woodland creatures (Dark Arts)".
- Uses per day: floor(skill / 3), plus the core `specialtybonus` if this is the player's specialty; every third skill level grants an immediate extra use.
- Fight skills:

| Skill | Cost | Effect |
|---|---|---|
| Skeleton Crew | 1 | If companions are enabled: a "Skeleton Warrior" companion (HP round(level*3.33)+10, scaled attack/defense) that ignores the companion limit. Otherwise a 5-round buff of round(level/3)+1 minions, up to round(level/2)+1 damage each |
| Voodoo | 2 | One hit for 1.5x to 3x the player's attack |
| Curse Spirit | 3 | 5 rounds, enemy deals half damage |
| Wither Soul | 5 | 5 rounds, enemy attack and defense x0 |

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Dark Arts | 0 |
| uses | Uses of Dark Arts allowed | 0 |

## Hooks
- `choose-specialty`: offers the specialty on the new-day specialty choice page (only when the player has none).
- `set-specialty`: shows the backstory page when it is picked.
- `specialtycolor`, `specialtynames`, `specialtymodules`: register the code, color, display name and module name with the core.
- `incrementspecialty`: +1 skill when the player has this specialty; every 3rd level also gives +1 use immediately.
- `newday`: sets uses to floor(skill/3), plus the core `specialtybonus` setting if this is the active specialty.
- `fightnav-specialties`: adds the skill links to the fight nav when uses allow.
- `apply-specialties`: applies the chosen skill and deducts its cost, or a 1-round "exhausted" message if not enough uses.
- `dragonkill`: resets skill and uses to 0.

## Database & files
- Install migrates the old core `accounts.darkarts` / `darkartuses` columns into module prefs, drops those columns, and converts `specialty='1'` to `'DA'`.
- Uninstall clears `specialty` for every account with `DA`.

## Notes
- Other modules read its `skill` pref (e.g. `scavenge` uses it to banish a wraith).
