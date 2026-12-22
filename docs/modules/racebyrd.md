# Race - Byrd

`classic-lotgd/racebyrd.php` · **Category:** Races · **Version:** 1.05 · **Author:** Enhas, based on racecat and racestorm by Shannon Brown and Chris Vorndran
**Requires:** raceelf 1.0
**Source:** Races__racebyrd.zip from dragonprime-reborn.ca

## Summary
A winged tree-dwelling race that lives in the Elf village. Byrds fight with a pet Hawk minion and hit harder, but are frailer. Unlocked after a few dragon kills. `racebyrdc` is the same race with its own village.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Install:** refuses unless `raceelf` is installed.
- **Race choice:** offered with at least `mindk` dragon kills (default 3). Home city is the Elf village (capital if `raceelf` is inactive); new characters (age 0) are moved there.
- **Combat buff "Byrd's Hawk"** (each new day, permanent, PvP and training): a Hawk minion hits the enemy for 0 to 1+ceil(level/3) per round; attack ×1.2, defense ×0.85, and `badguydmgmod` 1.1 (enemies deal 10% more damage).
- **When attacked in PvP:** the attacker faces the defender's Hawk (a temporary buff that hits the attacker), and the Byrd defender gets +20% attack, −15% defense, −10% hitpoints. The Hawk buff is stripped after the PvP fight ends.
- **`adjuststats`:** shows the same +20% attack / −15% defense / −10% max HP.
- **Mine:** `minedeathchance`% (70) death chance, with a save message.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Byrds to die in the mine | 70 |
| mindk | Dragon kills needed before the race is available | 3 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — Hawk buff, fixes home city.
- `pvpadjust` — applies the defender's Hawk against the attacker and adjusts defender stats.
- `adjuststats` — stat adjustment for display.
- `battle-victory`, `battle-defeat` — removes the PvP Hawk buff after PvP.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race display.

## Database & files
None. Uninstall resets Byrds to unknown race.

## Notes
- The setrace message ends with a stray backtick (`` ` ``), which can swallow the next colour code.
