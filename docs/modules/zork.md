# Zork

`classic-lotgd/zork.php` · **Category:** Forest Specials · **Version:** 1.01 · **Author:** Deadmouse with help from DaveS
**Requires:** None
**Source:** zork.zip from dragonprime-reborn.ca

## Summary
A once-per-day forest special parodying the Zork text adventure: in the growing dark the player must make three right choices before a Grue finds them. Success rescues Deadmouse for a random reward; too many wrong guesses lead to a fight with the Grue.

## What it does
- Forest event (chance 100, once per game day).
- Three stages, each with one correct choice; every wrong choice increases a counter, and the third wrong choice in a stage starts the Grue fight. Wrong choices already tried are not offered again.
  1. Search bushes / **trees** / house / mailbox: the trees hold a jewel-encrusted egg.
  2. **Smash** / throw / eat / open the egg: smashing reveals a golden key.
  3. Search house / rocks / bushes / **leaves**: the leaves hide a grate the key opens.
- Finally the player chooses to go down the hatch (reward) or refuse (Grue fight).
- **Reward** (one of four, equal chance, news entry): `mingold`–`maxgold` gold (25–1000); experience of level x `dmexp` (50) + DKs x `dmdkbonus` (4); `ffgain` forest fights (4); or `dmdeath` favour with Ramius (100). The text names a random other player as the one who locked Deadmouse in.
- **Grue fight**: level + `creaturelevel`, attack x `creatureattack`, defense x `creaturedefense`, HP x `creaturehealth` of the player's stats. Victory: 1 gold and level x `expgain` + DKs x `expbonus` experience. Defeat: death and loss of all gold on hand.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold / maxgold | Gold reward range | 25 / 1000 |
| ffgain | Forest fights reward | 4 |
| dmexp | XP per level reward | 50 |
| dmdkbonus | XP per dragon kill reward | 4 |
| dmdeath | Favour reward | 100 |
| creaturelevel | Grue level = player level + this | 1 |
| creatureattack | Grue attack multiplier | 1.4 |
| creaturedefense | Grue defense multiplier | 0.9 |
| creaturehealth | Grue HP multiplier | 1 |
| exploss | XP lost per level on defeat | 100 |
| expgain | XP per level for killing the Grue | 50 |
| expbonus | XP per dragon kill for killing the Grue | 4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| zorkperf | Did the event today | 0 |
| searchtimes | Wrong choices in the current stage | 0 |
| wrong1 / wrong2 / wrong3 | Which wrong choices were tried | 0 |

## Hooks
- `newday`: resets all prefs.
- Event hook `forest`: chance 100 via `zork_chance()` (0 once done today).

## Database & files
None. Reads a random living account for flavour text.

## Notes
- On defeat the experience loss is printed but never subtracted (only gold is lost).
- The multiplier settings are declared as `int`, so editing them in the module settings page may round 1.4 / 0.9 to whole numbers.
- `$id` is undefined in the random-player query, so it can pick the player themselves (handled by substituting another name).
