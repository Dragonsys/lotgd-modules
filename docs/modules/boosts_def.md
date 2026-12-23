# Defence Boost

`classic-lotgd/boosts_def.php` · **Category:** Boosts · **Version:** 0.1 · **Author:** R4000
**Requires:** boosts_admin 1.2
**Source:** boosts.zip from dragonprime-reborn.ca

## Summary
A server-wide "the gods have declared a boost" event: while switched on, every player gets a permanent Defence buff. Meant for weekend or holiday events.

## Resurrection compatibility
**Not planned for conversion.** Its permanent Defence buff needs `boosts_admin`, which is not planned, so this one stays unconverted.

## What it does
- When `booston` is enabled, the first time a player passes a new day, the village or the forest they receive the buff "Defence boost" (`defmod` = `multip`, default 2, i.e. double Defence), lasting until it is turned off (rounds -1, survives new days). The message `msgb` is shown when it is applied.
- When `booston` is turned off, the buff is stripped on the player's next village/forest/new-day visit.
- While enabled, the login page (index) also shows `msgb`.
- Switch it on and off from the module's settings (or, in theory, from the boosts_admin page, which has a save bug).

## Settings
| Setting | Description | Default |
|---|---|---|
| multip | Multiplier (Defence = original × this) | 2 |
| msga | Message shown each combat round | There is a boost to your Defence, thank the gods! |
| msgb | Message shown on login page / new day / when applied | The gods have declared a boost to Defence! |
| msgc | Header message (not implemented) | The gods have declared a boost to Defence. |
| days | Days to boost for (not implemented) | 1 |
| booston | Boost currently enabled? | 0 |

## Player preferences
None.

## Hooks
- `newday`, `village`, `forest`: apply or strip the buff `defboostv0.1`.
- `index`: shows `msgb` on the login page while enabled.

## Database & files
None.

## Notes
- The buff is only applied if the player does not already have it, so changing `multip` while enabled does not affect players who already have the buff until it is switched off and on again.
- `days` and `msgc` are not used.
