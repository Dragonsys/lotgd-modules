# Metal Mine Race Death Chances

`classic-lotgd/metalmine_raceminedeath.php` · **Category:** Materials · **Version:** 0.0.1 · **Author:** MarcTheSlayer
**Requires:** metalmine 5.0
**Source:** metalmine_raceminedeath_v0.0.1.zip from dragonprime-reborn.ca

## Summary
A settings-only helper for the Metal Mine: it supplies the per-race chance of being caught in the mine's cave-in event, so race modules no longer need their own `minedeathchance` setting.

## What it does
When the Metal Mine's race-based collapse event fires the `raceminedeath` hook, this module looks up the player's race and returns the configured death chance plus a race-specific "you escape unscathed" message and its translation schema. Races not in the list use the `default` chance and a generic message. No player-facing pages.

## Settings
| Setting | Description | Default |
|---|---|---|
| amazon | Chance for Amazons to die in the mine | 25 |
| barbarian | Barbarians | 25 |
| darkelf | Dark Elves | 10 |
| dragon | Dragons | 20 |
| drow | Drows | 80 |
| dwarf | Dwarves | 5 |
| elf | Elves | 90 |
| faerie | Faerie | 25 |
| felyn | Felynes | 40 |
| gargoyle | Gargoyles | 1 |
| ghoul | Ghouls | 25 |
| giant | Giants | 25 |
| gnome | Gnomes | 80 |
| goblin | Goblins | 30 |
| halfelf | Half-Elves | 90 |
| halfling | Halflings | 80 |
| human | Humans | 90 |
| imp | Imps | 25 |
| klingon | Klingons | 90 |
| lich | Lichs | 95 |
| lizardman | Lizardmen | 90 |
| paladin | Paladins | 15 |
| pirate | Pirates | 90 |
| searinoa | Searinoas | 60 |
| stormgiant | Storm Giants | 20 |
| troll | Trolls | 90 |
| vampire | Vampires | 20 |
| viking | Vikings | 40 |
| werewolf | Werewolves | 45 |
| default | Chance for an unknown race | 20 |

## Player preferences
None.

## Hooks
- `raceminedeath` – sets `chance`, `racesave` and `schema` in the hook arguments based on the player's race.

## Database & files
None.

## Notes
- Race names are matched case-sensitively; the Pirate case is written as lowercase `'pirate'`, so a race stored as "Pirate" falls through to the default.
- In Metal Mine the roll is `e_rand(1,100) < chance` and the player only suffers if an extra 1-in-5 roll also hits, so the effective danger is about a fifth of the setting.
- If another race module also answers `raceminedeath`, whichever runs last wins.
