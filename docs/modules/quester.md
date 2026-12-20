# Quester

`classic-lotgd/quester.php` · **Category:** Quest · **Version:** 0.9.3 · **Author:** Derek
**Requires:** None (uses cities if active)
**Source:** Quester.zip from dragonprime-reborn.ca

## Summary
Cedrik the bartender hands out randomly generated multi-stage quests: find named items or kill named monsters in the forest of a given city, ending with a boss. Note that the forest event gives a free gem to everyone not on an active quest step, at weight 100.

## What it does
- **Starting**: Inn > Cedrik > "Rumors". Accepting starts a quest of 2–6 stages (one boss plus 1–5 normal stages). With `autolvls` on, the length is picked at random from the enabled `lvl2`–`lvl6` settings; otherwise the player picks. Each normal stage is randomly an item ("Golden Grail of Wisdom") or a monster ("Iron Hydra of Pain") in a random city (excluding the capital and `excludecities`).
- **Forest event** (weight 100):
  - If the player has no quest, has finished the current stage, or (with cities) is not in the stage's city: "Fortune smiles on you" and +1 gem.
  - Item stage: random outcome – find it (free, or for one forest fight), help an old man (with or without a fight) to get it, or fight a guardian.
  - Monster stage or boss stage: a fight. Normal monsters have 110% of the player's attack and current HP (level +1); the boss has 125% (level +2).
  - Victory marks the stage done and gives 8% of current experience (10% for the boss), minimum 100. Defeat: death, lose all gold and 10% experience.
- **Turning in** (back at Cedrik): each normal stage pays `normreward` gold (default 1000) and gives the next stage; the boss pays `bossreward` (default 5000), news line, and adds quest-level Quester Points. Players can abandon a quest with no penalty.
- **Stats/HoF**: "Quester Points" in the stat bar; "Quester" ranking in the Hall of Fame (top `hoflist`).

## Settings
| Setting | Description | Default |
|---|---|---|
| normreward | Gold for a normal stage | 1000 |
| bossreward | Gold for a boss stage | 5000 |
| lvl2 | Allow 2-stage quests | 0 |
| lvl3 | Allow 3-stage quests | 1 |
| lvl4 | Allow 4-stage quests | 1 |
| lvl5 | Allow 5-stage quests | 1 |
| lvl6 | Allow 6-stage quests | 0 |
| autolvls | Choose quest length at random | 1 |
| excludecities | Cities not used (semicolon separated) | qexample1;qexample2;qexample3 |
| hoflist | Players shown in the HoF | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| questpoints | Quester Points | 0 |
| questlevel | Length of the current quest (0 = none) | 0 |
| leveltype | Current stage type (1 monster, 0 item) | 0 |
| levelname | Name of the current object/monster | (empty) |
| levelloc | City of the current stage | server village name |
| completed | Current stage completed | 0 |
| queststage | Current stage number | 1 |

## Hooks
- `ale`: "Rumors" nav at Cedrik's bar.
- `footer-hof`: HoF link.
- `charstats`: Quester Points.
- Event hook `forest` (weight 100).

## Database & files
None beyond module prefs.

## Notes
- **Balance:** the forest event has weight 100 and pays a gem whenever the player is not on an active stage in the right city, which is most of the time for most players.
- Monster defense uses `$session['user']['defence']` (misspelled), so quest monsters have 0 defense.
- With `autolvls` on and all `lvl2`–`lvl6` settings off, the random-level `while` loop never ends.
- Without the cities module, stages can be done anywhere.
