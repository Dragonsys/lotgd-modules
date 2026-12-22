# PdV - Spezialhändler, Fertigkeitenitems

`classic-lotgd/fertitemhaendler.php` · **Category:** Der Platz der Voelker · **Version:** 0.1 · **Author:** Michael Jandke
**Requires:** wettkampf 1.0, fertigkeiten 1.0
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
An unfinished (version 0.1) trader stall for the Platz der Voelker festival that sells items giving permanent bonuses to the Fertigkeiten skills. Texts and item names are German placeholders ("xyz, der Spezialitätenhändler", "klettern +1").

## Resurrection compatibility
**Not planned for conversion.** I'm skipping this stall.

## What it does
- While a festival is running (`fest` setting of wettkampf), each game day there is a `chance`% chance (default 40) that the stall is present. Wettkampf lists it through the `pdvstände` hook.
- The trader shows a table of items for all seven skills. The maximum bonus level a player can buy is min(5, floor(DKs/20)+1): +1 at 0–19 DKs up to +5 at 80+. Only items above the bonus the player already has for that skill are listed.
- Price: `goldcost` x level gold, and `gemcost` x level gems is displayed. Buying sets that skill's item bonus to the item level.
- The bonus is added to the skill value through the `fert-mod` hook of fertigkeiten (effective value capped at 100). It is permanent (not lost on DK).

## Settings
| Setting | Description | Default |
|---|---|---|
| goldcost | Gold per item (times bonus level) | 12000 |
| gemcost | Gems per item (times bonus level) | 12 |
| chance | Percent chance the stall appears during a festival | 40 |
| appear | Is the stall present right now (festival only) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bogen | Archery bonus from items bought here | 0 |
| klettern | Climbing bonus | 0 |
| kochen | Cooking bonus | 0 |
| musik | Music bonus | 0 |
| reiten | Riding bonus | 0 |
| schleichen | Sneaking bonus | 0 |
| schwimmen | Swimming bonus | 0 |

## Hooks
- `newday-runonce`: during a festival, rolls whether the stall is present.
- `pdvstände`: registers the stall name and presence with wettkampf.
- `fert-mod`: returns the player's item bonuses to lib/fert.php.

## Database & files
None.

## Notes
- The gem price is shown but never charged; only gold is deducted.
- The buy step doesn't check again that the level is allowed for the player's DKs or that the stall is present. It trusts the navigation, since forced navigation only allows the links the game offered.
- `appear` is only re-rolled while a festival runs, so the value from the last festival day stays set between festivals; whether that matters depends on wettkampf checking the festival itself.
- The prefs array has an entry with an empty key ("viewonly" array placeholder), and `fertitemhaendler_runevent` is an empty stub.
