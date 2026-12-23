# The Corpse in the Forest

`classic-lotgd/forestcorpse.php` · **Category:** Forest Specials · **Version:** 0.1 · **Author:** Jon Jagan, Six
**Requires:** alignment 1.0
**Source:** forestcorpse.zip from dragonprime-reborn.ca

## Summary
A forest event with a freshly killed animal by the trail. The player's choice shifts their alignment (good or evil) and gives a small reward or penalty: charm, a full heal, or a specialty level.

## Resurrection compatibility
**Not planned for conversion.** A forest event about a dead animal by the trail, with a small reward or penalty, adds little to play.

## What it does
- Forest event, chance 100 (always), no daily limit in practice (see notes).
- Choices:
  - **Search the corpse**: -1 charm, alignment -`alignbad` (5).
  - **Bury the poor thing**: +1 charm, alignment +`aligngood` (5), -1 forest fight.
  - **Fire up the grill and cook it**: HP restored to max, alignment -`alignworse` (10), -1 forest fight.
  - **Violate the corpse**: +1 specialty level (`increment_specialty`), -1 charm, alignment -`alignworst` (15), -1 forest fight.
  - **Leave**: nothing happens.
- Alignment changes are written to the `alignment` pref of the alignment module.

## Settings
| Setting | Description | Default |
|---|---|---|
| aligngood | Alignment points gained for burying | 5 |
| alignbad | Alignment points lost for searching | 5 |
| alignworse | Alignment points lost for grilling | 10 |
| alignworst | Alignment points lost for violating | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| corpse | Seen the corpse this new day | 0 |

## Hooks
- Event hook `forest` (chance from `forestcorpse_chance()`, always 100).
- `newday`: resets `corpse`.

## Database & files
None.

## Notes
- The `corpse` pref is never set to 1 and the chance function ignores it, so the event can repeat any number of times a day. Combined with "Violate", that is a +1 specialty level per encounter for one forest fight and one charm.
- Forest fights are decremented without checking for 0, so they can go negative.
- After a choice the player must click "Leave" to end the event (`specialinc` is only cleared there).
- `forestcorpse_leavecorpse()` is an empty, unused function.
