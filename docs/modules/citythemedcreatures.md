# City Themed Creatures

`classic-lotgd/citythemedcreatures.php` · **Category:** Forest · **Version:** 20160312 · **Author:** Sixf00t4, modified by MarcTheSlayer
**Requires:** None
**Source:** Cities__citythemedcreatures.zip from dragonprime-reborn.ca

## Summary
Lets admins tie forest creatures to a city so that, in that city's forest, location-specific monsters replace generic ones. Creature locations are set per creature in the creature editor (or with citythemedcreatures_editor).

## Resurrection compatibility
**Not planned for conversion.** It only matters with Cities (`cities`), which is not planned because the Villages module replaces it.

## What it does
- Every village visit records the player's location in `lastloc`.
- When a forest creature is generated (`buffbadguy`), if that creature is **not** marked "available in every forest", the module looks for forest creatures of the same level whose `creatureloc` is the player's last village, and replaces the encounter with one of them at random.
  - If `usestats` (global or per creature) is on, the whole creature (stats included) is swapped in.
  - Otherwise only the name, weapon, win/lose messages and AI script are swapped; the stats of the originally rolled creature are kept.
- Creatures marked "available in every forest" (the default) are never replaced.

## Settings
| Setting | Description | Default |
|---|---|---|
| usestats | Use the unbuffed hp/atk/def of the replacement creature | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lastloc | Where the player was last | Degolburg |

Creature preferences (`prefs-creatures`):

| Preference | Description | Default |
|---|---|---|
| creatureanywhere | Is this creature available in every forest | 1 |
| usestats | Use unbuffed creature hp/atk/def | 0 |
| creatureloc | Where this creature appears | capital |

## Hooks
- `buffbadguy`: replaces location-bound creatures with local ones.
- `village`: stores the player's location.

## Database & files
Reads `creatures` and `module_objprefs`.

## Notes
- The location check is written `!get_module_objpref(...creatureloc) != lastloc`, which is always true, so any location-bound creature is replaced, even in its own city. Location-bound creatures from other cities can still appear when the current city has none at that level.
- Because only non-"anywhere" creatures are replaced, a city only sees its themed creatures when core happens to pick a location-bound one; to make themed forests dominant, set most creatures to location-bound.
- The location name is put into SQL without escaping, so a city name containing an apostrophe breaks the query.
- Has an empty `run()` function.
