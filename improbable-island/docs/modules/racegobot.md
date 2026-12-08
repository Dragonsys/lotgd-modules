# Race - Gobot

`improbable-island/modules/racegobot.php` · **Category:** Races · **Version:** 2008-11-08 · **Author:** Dan Hall, based on the Humans race by Eric Stevens
**Requires:** None declared; uses cities, optionally racerobot
**Source:** lotgd-archivist/Improbable-Island

## Summary
A playable race for veterans: Gobots (robots on tyres) hit hard and repair themselves but have weak defence and low charm, and can switch "power modes" mid-fight. Available from 7 dragon kills. Mostly stock race code, but it has a PHP 8 syntax error and some leftover bugs.

## What it does
- **Choosing:** offered at the race choice screen only to players with 7 or more dragon kills. Home city is `Cyber City 404` if `racerobot` is active, otherwise the default village (set through the `cities` module's `homecity` pref).
- **Each new day** a Gobot gets permanent buffs (also in PvP and training):
  - Ultra-Lightweight Frame: defence ×0.5.
  - Lightning Fists: attack ×1.3.
  - Auto-Repair Subroutine: regenerates ceil(level/3) HP per round.
  - Cold: charm temporarily reduced by 80%.
  It also adds the `bonus` setting to turns (see Notes) and resets power mode and OverDrive.
- **In combat** (specialty fight navs):
  - Overclock – attack ×1.6, auto-repair off.
  - Underclock – attack ×0.8, regenerates level HP per round.
  - Reset – back to the default buffs.
  - Engage OverDrive – once per day, 5 rounds of attack ×1.5 and level HP regen.
- **Travel:** +15 travels per day (`count-travels`).
- **Restrictions:** blocks the `bloodbank` module link in villages and all healer potion links (Gobots cannot use the healer).
- **Mine:** death chance in the mine is `minedeathchance` (default 90%).
- On uninstall, all Gobots are reset to the unknown race.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance for Gobots to die in the mine (0–100) | 90 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Points in Gobot Talents (unused) | 0 |
| uses | Uses of Gobot Talents awarded at new day | 0 |
| reset | Reset specialty (unused; the code that read it is commented out) | 1 |
| status | Power mode: 1 underclocked, 2 normal, 3 overclocked | 0 |
| overdrive | OverDrive available | 0 |

## Hooks
- `chooserace`, `setrace`, `racenames` – standard race registration.
- `newday` – applies buffs, sets home city, resets power options.
- `raceminedeath` – sets mine death chance.
- `fightnav-specialties`, `apply-specialties` – power-mode combat options.
- `count-travels` – +15 travels.
- `village` – blocks the blood bank link.
- `potion` – blocks healer potion links.

## Database & files
No tables. Uninstall updates `accounts.race`.

## Notes
- `$word = $bonus==1?$one:$bonus==2?$two:$three;` is an unparenthesised nested ternary, which is a fatal compile error on PHP 8, so the module will not load there. The variable is never used; deleting the line fixes it.
- The `bonus` setting does not exist, so 0 extra turns are added even though the message says "four extra jungle fights".
- `uses` is set to 4 but never decremented, so the power-mode options can be switched every round; only OverDrive is limited.
- `$spec` is undefined, so the skill links carry an empty `skill=` value (works by accident).
- The `validlocation`/`validforestloc` cases exist but those hooks are not registered.
- Otherwise stock-compatible (uses the `cities` module and optionally `racerobot`; the `bloodbank` block is harmless if absent).
