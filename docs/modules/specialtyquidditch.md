# Specialty - Quidditch Skills

`classic-lotgd/specialtyquidditch.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** JollyGG
**Requires:** None
**Source:** harry-potter-specialty-pack-2-JollyGG.zip from dragonprime-reborn.ca

## Summary
A Harry Potter themed specialty (code `QS`) for a Voldemort-flavoured server, adapted from a Tactics specialty. Unlocked by dragon kills (called "Voldemort Encounters" in the text).

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code QS); core accepts only DA/MP/TS from the bundled modules. Details: (S): code QS is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered at new day once the player has `mindk` dragon kills. Choosing it adds `cost` to spent donation points.
- **Fight skills:**
  - Higher Elevation (1) – attack and defence x1.3, 5 rounds.
  - Bludger Bat (2) – enemy defence x0, 2 rounds.
  - Quaffle Barrage (3) – attack x1.8, 7 rounds.
  - Ambush (5) – level/2+2 minions, up to level/2+4 damage each, 5 rounds.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + 1.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many VEs (dragon kills) needed before the specialty is available | 10 |
| cost | Donation points charged when chosen | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Quidditch Skills | 0 |
| uses | Uses of Quidditch Skills allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer, intro text, point charge.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames` (conditional, as in Psychic Powers), `specialtycolor`, `specialtymodules` – code `QS`, colour `` `7 ``.
- `dragonkill` – resets skill/uses.
- `pointsdesc` – Lodge description.
- `castlelib`, `castlelibbook` – registered but not handled.

## Database & files
No tables.

## Notes
- **Uninstall bug:** it clears specialty `TA` instead of `QS`, so Quidditch players keep a dead specialty code and Tactics players lose theirs.
- If `cost` is set, `choose-specialty` does not check points before charging them.
- `pointsdesc` outputs undefined variables when `cost` is 0.
