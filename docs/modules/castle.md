# The castle

`classic-lotgd/castle.php` · **Category:** Castle · **Version:** 1.2 · **Author:** Apollon
**Requires:** None
**Source:** castleV1.2.zip from dragonprime-reborn.ca

## Summary
English translation of the German `burg` module: a castle above one village with a chat courtyard, a tower that gives charm (or kills you), and a tavern selling food and drink. Because of a bug, its village link opens the `burg` module instead of this one.

## What it does
- Village description line (`cade`) and a village nav in `castleloc`. The castle is named `cana` (default Thunderpoint).
- **Courtyard:** description, commentary section `castle`, navs to the keep and tavern; other modules can add navs via the `castle` hook.
- **Climb the Keep:** 9/12 nice view, 2/12 +1 charm, 1/12 the player falls and dies (gold lost, 3% experience lost, +15 favor, news entry).
- **Tavern:** prices scale with level; requires at least one forest fight left.
  - Mush (11 × level): +1 turn, -1 turn or nothing.
  - Partridge (25 × level): ±1 turn and heal 2.5 × level HP.
  - Wild pig (35 × level): ±1 turn and hitpoints set to max × 1.02 or max × 1.01 (see Notes).
  - Spring water (8 × level): 20% heal 2.5 × level HP.
  - Grape juice (10 × level): 20% hitpoints to max × 1.01 (see Notes).
  - Milk (12 × level): 20% drunkenness -5.
- The readme (`classic-lotgd/castle/readme.txt`) mentions `cloud.php`. That is [The cloudisland](cloud.md), which is in this repo and adds a garden to the castle through the `castle` hook.

## Settings
| Setting | Description | Default |
|---|---|---|
| castleloc | Village where the castle appears | default village |
| cade | Text added to the village description | High above the city lies the castle, the home of the rulers of this world. |
| cana | Name of the castle | Thunderpoint |

## Player preferences
None.

## Hooks
- `village`: adds the nav (see Notes).
- `village-desc`: adds `cade` to the village description.
- `moderate`: adds the `castle` commentary section.
- Provides `castle_desc` and `castle` for add-on modules.

## Database & files
Commentary section `castle`. Readme: `modules/castle/readme.txt`.

## Notes
- **Broken link:** the village nav is the German "Zur Burg" pointing to `runmodule.php?module=burg`, so players reach the `burg` module (or an error if it is not installed) and never see this castle. Fixing it needs the URL changed to `module=castle`.
- **Exploit:** Wild pig (second outcome) and grape juice use `maxhitpoints *= 1.01`, permanently raising maximum hitpoints by 1% each time.
- Wild pig checks for 25 × level gold but charges 35 × level, so gold can go negative.
- Milk can push drunkenness below 0.
- After dying in the tower the only nav is the Daily News.
