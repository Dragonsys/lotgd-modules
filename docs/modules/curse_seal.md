# Curse Seals

`classic-lotgd/curse_seal.php` · **Category:** Extraordinary Abilities · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** vampirelord 1.1 (Mike Counts / XChrisX conversion)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Orochimaru's Curse Seal for evil characters: a risky procedure at the Vampire Lord grants a seal with two levels of combat power-ups. Level 1 doubles specialty uses; Level 2 doubles attack and defence but permanently erodes max HP. Level 2 is earned by sparring with the Sound Five in a forest event.

## Resurrection compatibility
**Not planned for conversion.** This Naruto or Bleach content belongs to a system that is not converted or not planned.

## What it does
- **Getting the seal** (inside the Vampire Lord event): players with at least `dk` dragon kills, no seal and (if the alignment module is active) evil alignment see "Offer N hitpoints for more power".
  - Offering lowers alignment by 10. The next page decides survival: 1 in `survival` chance (default 1 in 10).
  - Survive: the seal is granted (Level 1), max HP drops by the vampirelord `lifecost` setting, HP is set to 1.
  - Fail: the player dies and loses all gold on hand; they may try again later.
- **In combat** (specialty nav):
  - **Level 1** (once per day, the buff lasts until new day): alignment −3, all specialtysystem chakra uses are refilled/doubled, and `uses` of other specialty modules are doubled.
  - **Level 2** (needs Level 2 seal, Level 1 active and max HP above level × 10): a buff of `rand(level, 20)` rounds with ×2 attack, ×2 defence and an extra hit for `attack/2`–`attack` damage; alignment −6. First use per day: 50% chance of −1 permanent max HP. Each further use that day: −1 to N permanent max HP (N = uses so far today) and −1 attack; refused if it would drop max HP below level × 10.
- **Sound Five forest event** (only in the `locationfive` city, only with a Level 1 seal held for 2+ days; chance `log(days) × 10`):
  - **Investigate**: 1/6 beaten to 10% HP, 1/6 beaten to 15% HP, 4/6 find the training ground and may spar.
  - **Sparring**: ten random exchanges; a positive score counts as one successful session. Sparring always uses up all remaining forest turns. After `level2` successful sessions (default 10) the seal becomes Level 2.
- **Bio**: shows "Seal: <name> [Level 2]".
- **New day**: increments days held and resets the Level 2 use counter.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the seal | Curse Seal |
| dk | DKs needed before the Vampire Lord offers it (2–15) | 8 |
| survival | Out of x, how many survive the procedure (1 survives) | 10 |
| level2 | Successful sparring sessions needed for Level 2 | 10 |
| soundfive | Name of the Sound Five | Sound Five |
| locationfive | City where the Sound Five event happens | (none) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasseal | 0 = none, 1 = Level 1, 2 = Level 2; negative after failed attempts | 0 |
| days | Days the seal has been held | 0 |
| sparring | Successful sparring sessions with the Sound Five | 0 |
| todaylevel2 | Level 2 uses today | 0 |

## Hooks
- `bioinfo` (priority 20) – seal line in the bio.
- `vampirelord_offering` (priority 50) – offer nav in the Vampire Lord event.
- `fightnav-specialties` (priority 1) – Level 1 / Level 2 combat navs.
- `apply-specialties` – applies the chosen level (`modules/curse_seal/apply.php`).
- `newday` – day counter and Level 2 reset.
- Event hook `forest` – Sound Five event (`modules/curse_seal/curse_seal_chance.php`).

## Database & files
- Helper folder `modules/curse_seal/`: `apply.php` (combat effects), `run.php` (offer/survival pages), `runevent.php` (Sound Five event), `curse_seal_chance.php` (event odds). `getinfo.php` is an unused older copy of the module info (with a dragonprime.net download URL).
- Level 1 reads `module_hooks` to find old-style specialty modules and updates their `uses` prefs directly in `module_userprefs`.

## Notes
- The `vampirelord` module in this repo is a different, older module (genmac, v1.0) that does not fire `vampirelord_offering` or have the `vampirelord`/`lifecost` settings; the seal can only be obtained with the Shinobi Legends / XChrisX vampirelord 1.1.
- Optional integration with `alignment` and `specialtysystem`.
- The Level 2 erosion message says "lose N permanent attack points" but only 1 attack is removed.
- The "Body too fragile" nav check uses current max HP, while the apply step checks max HP after the loss, so the nav may show and then refuse.
- The survival text prints a random "one out of N" figure unrelated to the real odds.
