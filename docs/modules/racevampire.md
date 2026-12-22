# Race - Vampire

`classic-lotgd/racevampire.php` · **Category:** Races · **Version:** 1.2 · **Author:** Thanatos, based on Eric Stevens's racevampire
**Requires:** None (`cities` optional)
**Source:** Races__RacePack.zip from dragonprime-reborn.ca

## Summary
A fully configurable Vampire race with a race-level system: every `cre_req` wins raises the player's Vampire level, which increases the race bonuses. The defaults are extremely strong, and with the default `dk_req` of 0 the race is never offered at all (see Notes).

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `racevampire` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered only when the player's `race_on` pref is set (default yes) and the `dk_req` setting is non-zero. The player's dragon kills are not checked. Home city is `startloc` (default the main village).
- **Every new day** (values scale with the race level `level`):
  - +`hpup` hit points (default 10) + `levelhpinc` (50) per level.
  - +`turnsup` forest fights (default 5) + `levelturninc` (1) per level.
  - +`pvpup` PvP fights (default 0) + `levelpvpinc` per level.
  - Permanent buff `buffname` (default "Vampireish Strength"): attack ×`atkmod` (1.7) + 0.03/level, defence ×`defmod` (1.5) + 0.02/level, enemy damage ×`badguydmgmod` (1.2), lifetap `lifetap` (10) + 1/level, and a damage-shield value (see Notes). Works in PvP and training.
- **Gold:** creature gold multiplied by `goldmod` (0.5) + level × `goldmodlvl`.
- **Race levels:** each forest battle win or PvP win adds 1 to `cre`; at `cre_req` (default 350) the level goes up by 1, up to `levels` (default 100). Character stats show "Vampire(Level N)".
- **Mine:** `minedeathchance`% (default 0) death chance.

## Settings
| Setting | Description | Default |
|---|---|---|
| turnsup | Extra turns | 5 |
| pvpup | Extra PvPs | 0 |
| buffname | Buff name | `@Vampireish Strength`0 |
| hpup | Hitpoint bonus | 10 |
| atkmod | Attack bonus (multiplier) | 1.7 |
| defmod | Defence bonus (multiplier) | 1.5 |
| badguydmgmod | Enemy damage multiplier | 1.2 |
| goldmod | Gold multiplier | .5 |
| lifetap | Lifetap | 10 |
| dmgshield | Damage shield | 0 |
| startloc | Starting village | main village name |
| minedeathchance | Chance for Vampires to die in the mine | 0 |
| dk_req | DKs needed before the race is available | 0 |
| racename | Race name (hidden) | Vampire |
| levels | Max race levels (0 disables) | 100 |
| levelatkinc | Attack multiplier added per level | .03 |
| leveldefinc | Defence multiplier added per level | .02 |
| levelturninc | Turns added per level | 1 |
| levelpvpinc | PvP fights added per level | 0 |
| levelhpinc | Hit points added per level | 50 |
| levelltinc | Lifetap added per level | 1 |
| leveldsinc | Damage shield added per level | 0 |
| goldmodlvl | Gold multiplier added per level | 0 |
| cre_req | Battle victories required per race level (0 disables) | 350 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| level | Race level | 0 |
| cre | Battle victory points | 0 |
| race_on | Can user become this race? | 1 |

## Hooks
- `chooserace`, `setrace` — race option and home city.
- `newday` — applies all bonuses and the buff.
- `creatureencounter` — gold multiplier.
- `battle-victory`, `pvpwin` — race level progress.
- `charstats` — Race and level.
- `raceminedeath` — mine death chance.
- `racenames` — registers the race name.

## Database & files
None. Uninstall tries to reset `accounts.race`.

## Notes
- **Never offered by default:** `chooserace` requires `dk_req` to be truthy instead of comparing it with the player's dragon kills. With the default 0 nobody sees the race; any non-zero value makes it available to everyone regardless of DKs.
- **Balance:** `lifetap` is a heal ratio in LotGD, so the default 10 heals ten times the damage dealt every round, on top of ×1.7 attack and ×1.5 defence. Race level 100 would add +5000 HP per day.
- The buff key is written as `dmgshield`; core uses `damageshield`, so the damage-shield settings do nothing.
- Uninstall matches `race='Vampire '` (trailing space), so players are not reset.
- `cre` is compared with `==`, so lowering `cre_req` below a player's current count stops them levelling.
- No `_run` function; shares the name "Vampire" with `racevamp`.
