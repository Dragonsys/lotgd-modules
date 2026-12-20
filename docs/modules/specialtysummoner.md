# Specialty - Summoner

`classic-lotgd/specialtysummoner.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Admin Lexington
**Requires:** None
**Source:** Specialties__specialtysummoner.zip from dragonprime-reborn.ca

## Summary
A summoning specialty (code `SU`) whose four skills call minions that scale with the player's level. Optionally gated by dragon kills and donation points.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code SU); core accepts only DA/MP/TS from the bundled modules. Details: (S): code SU is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered at new day if the player has `mindk` dragon kills and `cost` unspent donation points (nothing is spent).
- **Fight skills** (all multi-minion damage buffs; rounds and minions scale with level):
  - Summon Animals (1) – level+3 rounds, level/3+1 minions, up to level/3+1 damage.
  - Summon Spirits (2) – level+7 rounds, same minions/damage.
  - Summon Demons (3) – level x1.5 rounds, level+1 minions, up to level/2 damage.
  - Summon Heroes (5) – level x2 rounds, level+1 minions, up to level+1 damage.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + `specialtybonus`.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 0 |
| cost | Donation points needed before the specialty is available | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Summoner | 0 |
| uses | Uses of Summoner allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – code `SU`, colour `` `! ``.
- `dragonkill` – resets skill/uses.

## Database & files
No tables. Install migrates old `accounts.summoner`/`summoneruses` columns and converts every account with specialty `1` to `SU`. Uninstall clears `SU`.

## Notes
- Install rewrites specialty `1` (old core Dark Arts code) to Summoner; Profit Skills does the same, so whichever installs first wins.
- At high levels the skills are very strong (e.g. a level-15 Summon Heroes is 30 rounds of 16 minions).
