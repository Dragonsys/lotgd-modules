# Dragon Buffercizer

`classic-lotgd/dragonbuffercizer.php` · **Category:** Dragon Mods · **Version:** 1.1 · **Author:** Dan Norton
**Requires:** None

## Summary
Lets the admin change how the Green Dragon's attack, defense and hit points are calculated, and optionally gives the dragon a fire-breath buff. With default settings it changes nothing.

## What it does
When the dragon fight is set up:
- **Fire breath** (if `breathfire` is on): with roughly `firechance` percent chance, applies a "Dragon Fire" buff to the player for 30 rounds: one hit per round for 0 to max damage, where max = `firebase` + `firebydk` x DKs + `firebydkpoints` x DK points. DK points here = (max HP - 150)/5 plus one per DK point spent on attack or defense (only counted if `firebydkpoints` > 0).
- **Stats:** each of attack, defense and HP becomes a weighted average of three models:
  - standard: the core's own dragon stats (weight W1 `standardweight`);
  - doppelganger: the player's attack, defense and max HP times `attackratio`, `defenseratio`, `hpratio` (weight W2 `doppleweight`);
  - DK model: base + DKs x rate (`dkbase*` / `dk*rate`) (weight W3 `dkmodelweight`).
  Formula: stat = (W1 x standard + W2 x doppel + W3 x dk) / (W1 + W2 + W3).
- Optional extra randomization of +/- `randompercent` percent (see Notes).
- The settings page includes a short manual as notes.

## Settings
| Setting | Description | Default |
|---|---|---|
| breathfire | Allow dragon to breathe fire as a buff | false |
| firebase | Base max buff fire damage | 0.0 |
| firebydk | Max buff fire damage per DK | 0.0 |
| firebydkpoints | Max buff fire damage per DK point | 0.0 |
| firechance | Chance of dragon breathing fire (0-100, step 5) | 20 |
| standardweight | W1 - weight of standard dragon stats | 1.0 |
| doppleweight | W2 - weight of scaled doppelganger stats | 0.0 |
| dkmodelweight | W3 - weight of DK model stats | 0.0 |
| statrandom | Allow further randomization of stats | true |
| randompercent | Maximum percentage randomization allowed | 5 |
| attackratio | Ratio of dragon's attack to player's | 1.1 |
| defenseratio | Ratio of dragon's defense to player's | 1.1 |
| hpratio | Ratio of dragon's HP to player's | 1.5 |
| dkbasehp | Base dragon hitpoints | 300 |
| dkhprate | Dragon HP increase per DK | 3 |
| dkbaseatk | Base dragon attack | 30 |
| dkatkrate | Dragon attack increase per DK | 0.4 |
| dkbasedef | Base dragon defense | 30 |
| dkdefrate | Dragon defense increase per DK | 0.4 |

## Player preferences
None.

## Hooks
- `buffdragon` — applies the fire buff and recalculates the dragon's stats.

## Database & files
None.

## Notes
- Bug: `statrandom` is read with `get_module_pref` instead of `get_module_setting`. There is no such pref, so the extra randomization never happens regardless of the setting.
- The code has cases for `dragonkilltext` and `shades` that strip the fire buff, but those hooks are never registered, so that code never runs.
- The fire check is `e_rand(1,100) < firechance`, so the real chance is one point lower than the setting (19% at the default 20).
- `dkatkrate` and `dkdefrate` are declared as `int` but default to 0.4.
- Uses `each()`, removed in PHP 8 (only reached when `firebydkpoints` > 0).
- Setting all three weights to 0 causes a division by zero.
- Writes debug lines on every hook call.
