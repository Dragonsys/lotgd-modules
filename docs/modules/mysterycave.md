# Cave of Mystery

`classic-lotgd/mysterycave.php` · **Category:** Forest Specials · **Version:** 1.5 · **Author:** Akutozo, Kalazaar, tweaks by Kalisiin
**Requires:** None (but see the `nav1`-`nav3` settings)
**Source:** MysteryCave1.5.zip from dragonprime-reborn.ca

## Summary
A once-per-day forest event where the player can enter a cave and get one of ten random outcomes, from a free new day or gems to losing all gold and turns.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** One of ten cave outcomes is a free new day, which core refuses; the other nine work. Details: Case 1 resets `lasthit` to give a new day (`mysterycave.php:72-76`). Core uses the `lastnewday` marker before `lasthit` (`lib/newday_daily.php:126-131`), so this outcome does nothing. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- Forest event, chance 100 unless the player already saw it today.
- The player can "Look" inside (goes to `runmodule.php?module=mysterycave&op=look`) or return to the forest.
- Inside, 1-10 is rolled:
  1. "New Day Cave": `lasthit` is reset so the player gets a new day immediately; news entry.
  2. Gems: random 1 to (dragonkills x `addgems`).
  3. "Old Day Cave": forest turns set to 0; news entry.
  4. Hitpoints set to 1, turns halved, all gold on hand lost.
  5. Mooned by the `name` setting; news entry, no effect.
  6. One of three 8-round "Mystery Buff"s: attack x`lightningbuff1` / defence x`lightningbuff2`, regen `hpgain`, or one minion.
  7. "Bright Light" link to another forest event (`forest.php?eventhandler=module-<nav1|nav2|nav3>`).
  8. +`goldinchest` gold.
  9. +5% experience.
  10. Hitpoints x1.10.
- The readme warns that the three linked modules (findgem, stonehenge, glowingstream by default) must exist or be changed in settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of person mooning | some guy |
| addgems | Max gems given per DK of user | 3 |
| goldinchest | Gold given | 500 |
| lightningbuff1 | Buff 1 - attack modifier | 1.73 |
| lightningbuff2 | Buff 1 - defence modifier | 0.79 |
| hpgain | Buff 2 - regeneration | 3 |
| minmin | Buff 3 - minimum minion damage | 1 |
| maxmin | Buff 3 - maximum minion damage | 5 |
| nav1 | First linked forest module | findgem |
| nav2 | Second linked forest module | stonehenge |
| nav3 | Third linked forest module | glowingstream |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| today | Has the player seen this special today? | 0 |

## Hooks
- `newday`: resets `today`.
- Event hook `forest`: chance 100, or 0 if seen today.

## Database & files
None. `mysterycave/Instructions.txt` explains the settings.

## Notes
- Outcome 1 hands out a full extra new day (1 in 10 chance, once per day), which is generous.
- Outcome 2's text says the new day is lost, but nothing is taken. A player with 0 dragon kills gets `e_rand(1,0)`.
- The minion buff sets `minbadguydamage` twice, so `maxmin` is never used and no `maxbadguydamage` is set.
- Buff settings are declared `int` though defaults are decimals.
- Outcome 7 links to `forest.php?eventhandler=...`; if the named module is not installed the link fails.
