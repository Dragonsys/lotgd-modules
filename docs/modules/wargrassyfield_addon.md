# Grassy Field - Addon

`classic-lotgd/wargrassyfield_addon.php` · **Category:** Clanwar · **Version:** 1.2 · **Author:** CortalUX
**Requires:** clanwar 1.9, grassyfield 1.1
**Source:** Clans__clanwarpack.zip from dragonprime-reborn.ca

## Summary
A clanwar add-on for the Grassy Field forest event: during a clan war, the player can attack a member of an opposing side there for Sneak Points. As written, the attack link never appears and would point to a wrong module.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: its attack link never appears.

## What it does
- Meant to add **Attack the infidel!** in the Grassy Field during a clan war, once per day.
- The fight is against "An evil clanmember" (one level below the player, about the player's stats, up to 999 gold, experience = 10% of the player's).
  - Win: normal forest-style rewards (gold, 1 in 25 gem chance, experience, flawless-fight turn), -1 alignment if alignment is active, and the side gains `snkp` points.
  - Lose: dead, all gold lost, -10% experience, news line, side loses `atkdie` points.
  - Running: 1 in 3 succeeds (`atkruns` points lost) else the fight continues (`atkrunf` points lost).

## Settings
| Setting | Description | Default |
|---|---|---|
| snkp | Points for winning the attack | 0 |
| atkdie | Points lost for dying | 0 |
| atkrunf | Points lost for a failed run | 0 |
| atkruns | Points lost for a successful run | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasfight | Has fought a clan member today | 0 |

Per clan (`prefs-clans`): `snkp`, sneak points (0).

## Hooks
- `clanwar-points`: adds this module's points to "Sneak Points".
- `footer-forest`: meant to add the attack link in the Grassy Field.

## Database & files
None. Includes `modules/clanwar.php` at file level.

## Notes
- The `footer-forest` handler uses `$session` without `global $session`, so the Grassy Field check is always false and the link never appears.
- The link points to `module=wargrassyfield_addon_addon`, which does not exist.
- The `newday` case that resets `hasfight` is never registered, so once a player fights, they can never fight again.
- `fightnav()` is called without a target script, so fight links would not return to this module.
- Same `align()` problem as the other clanwar add-ons (it lives in `modules/alignment/func.php`).
