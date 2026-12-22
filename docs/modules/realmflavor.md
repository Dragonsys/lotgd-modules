# Realm Flavor

`classic-lotgd/realmflavor.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Robert
**Requires:** None
**Source:** realmflavor.zip from dragonprime-reborn.ca

## Summary
A text-only forest event that shows one of 20 short atmospheric scenes (noises, tracks, a raiding party, fairies playing). It has no effect on the player; the names used in the scenes are configurable to fit your realm.

## Resurrection compatibility
**Not planned for conversion.** This text-only forest event has no rewards or penalties.

## What it does
- Forest event, weight 10. No choices and no rewards or penalties.
- Picks one of 20 scenes at random. Some scenes insert the setting values, e.g. an abandoned `building`, a passing group of `name1` or `name2`, the cackle of the `name3`, a `name4` blocking the path, `name5` playing, a `spellcaster` casting.

## Settings
| Setting | Description | Default |
|---|---|---|
| building | Name of abandoned building | `^Elf Treehouse |
| name1 | Name of a race's knights (plural) | `6Dwarf Knights |
| name2 | Name of a race's warriors (plural) | `@Troll Warriors |
| name3 | Name of the realm's evil female | `3old Gypsy woman |
| name4 | Name of a deadly foul creature | `@Basilisk |
| name5 | Name of friendly joyful creatures | `%Fairies |
| spellcaster | Name of a spell caster | `3Druid |

## Player preferences
None.

## Hooks
- Event hook `forest` — chance 10.

## Database & files
None.

## Notes
- Harmless; it uses up a forest event slot without costing a turn.
