# Specialty - Chicken Mage

`classic-lotgd/specialtychickenmage.php` · **Category:** Specialties · **Version:** 1.1 · **Author:** Ben Wong
**Requires:** None (optionally `moons`)

## Summary
A joke specialty whose powers summon attacking chickens. Optionally only selectable after a minimum number of dragon kills and during a full moon.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code CM); core accepts only DA/MP/TS from the bundled modules. Details: (S): code CM is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- Shown on the new-day specialty choice as "Working on a farm with a lot of chickens (Chicken Mage)", code `CM`, only if the player has at least `mindks` dragon kills.
- If `reqmoons` is on and the `moons` module is active, it is only offered when at least one enabled moon is full (its position between 50% and 62% of its cycle). If `moons` is not active, the moon check is skipped.
- Uses per day: floor(skill / 3), plus the core `specialtybonus` (default 1) if this is the player's specialty. Every third skill level also grants an extra use immediately.
- Fight skills (all 5 rounds):

| Skill | Cost | Effect |
|---|---|---|
| Raw Eggs | 1 | ceil(level/3) minions, up to 2 damage each |
| Swarm of Chicks | 2 | ceil(level/4) minions, 1 to ceil(level/4) damage |
| Fluttering Hens | 3 | ceil(level/7) minions, 3 to round(level/2) damage, enemy attack x0.8 |
| Squawkin' Fightin' Rooster | 5 | 1 minion, round(level/2) to level damage |

## Settings
| Setting | Description | Default |
|---|---|---|
| mindks | Minimum DKs required before available | 1 |
| reqmoons | Link the availability to a full moon? (needs `moons`) | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Chicken Mage | 0 |
| uses | Uses of Chicken Mage allowed | 0 |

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
No tables. Uninstall clears `specialty` for every account with `CM` so they re-choose.

## Notes
- Built on the core specialty template (same structure as Dark Arts).
- With default settings the specialty is never available to new players (needs 1 DK) and rarely available at all if `moons` is active.
