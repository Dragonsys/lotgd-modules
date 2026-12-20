# The Flu

`classic-lotgd/theflu.php` · **Category:** Forest Specials · **Version:** 1.3 · **Author:** MR Zone
**Requires:** None
**Source:** theflu.zip from dragonprime-reborn.ca

## Summary
Players can catch the flu in the forest, while travelling, or from a sick clan member. While sick they carry a small attack and defense penalty for a few days, then get a few days of immunity.

## Resurrection compatibility
**Not planned for conversion.** An older version of `getflu`, a rewrite that adds PvP spread, a Hall of Fame and a cure with tissues.

## What it does
- **Forest / travel event** (weights 80 and 25): roll 0–100 against `fluchance` (default 30). On a hit, and if the player is not in a safe period, they get the flu for `flulast` days (default 3) and the "Flu Sickness" buff. Otherwise "you start to feel a little ill, but it soon passes".
- **New day**:
  - If infected with days left, the counter drops by 1 and the buff is reapplied with a coughing message.
  - When days reach 0 the player is cured and gets `dayssafe` days (default 3) of immunity.
  - During immunity the counter just counts down.
  - Otherwise, clan members roll against `fluclanchance` (default 30); if any member of the clan currently has the flu, the player catches it.
- The buff lasts until removed: defense multiplied by `defeffect` (0.95) and attack by `atkeffect` (0.98); whether it applies in PvP and against masters is configurable.
- Install per the readme: `theflu.php` in modules and `flu.php` in `modules/lib` (both already in place here).

## Settings
| Setting | Description | Default |
|---|---|---|
| fluchance | Chance to get the flu | 30 |
| fluclanchance | Chance to get the flu from another clansman | 30 |
| buffname | Name for the flu sickness | `6Flu Sickness |
| flulast | Number of days flu lasts | 3 |
| dayssafe | Days user is safe from flu when infection ends | 3 |
| defeffect | Defense multiplier while sick | .95 |
| atkeffect | Attack multiplier while sick | .98 |
| trainapply | Does flu affect users when fighting masters | 1 |
| pvpapply | Does flu affect users when fighting PvP | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasflu | Is user infected? | 0 |
| fludays | Days left of flu infection | 0 |
| safedaysleft | Days of immunity left | 0 |

## Hooks
- `newday` – counts down sickness/immunity, cures, clan infection.
- Event hook `forest` – infection event, chance 80.
- Event hook `travel` – infection event, chance 25.

## Database & files
No tables. Helper functions in `modules/lib/flu.php` (an identical copy is in `modules/theflu/lib/flu.php` from the archive), plus `modules/theflu/readme.txt`. The clan check joins `accounts` with `module_userprefs`.

## Notes
- `lib/flu.php` provides `theflu_flueffect()`, `theflu_poison()` and `call_flucure()` that other modules can call to infect or cure players.
- The clan-infection query excludes `acctid<>$clanid` instead of the player's own account id (harmless, since the player is not infected at that point).
- New day prints the clan id to the player (`output($clanid)`, leftover debug).
- The admin debug lines use `superuser && SU_EDIT_USERS` (logical, not bitwise), so any staff member sees them.
- The cure removes the buff with `apply_buff('flu', "")` rather than `strip_buff()`.
- The module's run page only shows a "Refresh" and village link (test code commented out).
