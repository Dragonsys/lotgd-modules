# XP Boost

`classic-lotgd/boosts_xp.php` · **Category:** Boosts · **Version:** 0.1 · **Author:** R4000
**Requires:** boosts_admin 1.2
**Source:** boosts.zip from dragonprime-reborn.ca

## Summary
A server-wide boost that multiplies the experience forest creatures give while it is switched on. Meant for event weekends; the multiplication logic may apply twice (see Notes).

## Resurrection compatibility
**Not planned for conversion.** It requires `boosts_admin`, which is not planned, so this one is left out too.

## What it does
- While `booston` is enabled, every creature encounter has its `creatureexp` multiplied by `multip` (default 2). The extra amount is stored in the player's `xpbonus` pref.
- On a battle victory the message `msga` is shown with the bonus amount.
- While enabled, the new-day page and the login page show `msgb`.

## Settings
| Setting | Description | Default |
|---|---|---|
| multip | Multiplier | 2 |
| msga | Battle message (%d = bonus) | You have gained %d extra XP points due to the boost! |
| msgb | Message on login page / new day | The gods have declared a boost to Experience! |
| msgc | Header message (not implemented) | The gods have declared a boost to Experience. |
| days | Days to boost for (not implemented) | 1 |
| booston | Boost currently enabled? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| xpbonus | XP bonus points from the last encounter | (none) |

## Hooks
- `creatureencounter`: multiplies `creatureexp` on the creature.
- `battle-victory`: prints `msga`, then falls through into the encounter code.
- `newday`, `index`: show `msgb`.

## Database & files
None.

## Notes
- The `battle-victory` case has no `break`, so it falls through and multiplies `creatureexp` in the victory hook's arguments a second time and overwrites `xpbonus`. Whether that doubles the reward again depends on how the core uses that hook's return value; the author's warning about a player receiving 40000+ experience is probably related.
- `days` and `msgc` are not used. The `xpbonus` pref and `%d` placeholder names are left over from the XP version in the gold module.
