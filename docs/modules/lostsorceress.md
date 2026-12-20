# Lost Sorceress

`classic-lotgd/lostsorceress.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** shadowblack
**Requires:** None declared (needs `modules/alignment/func.php` from the alignment module)
**Source:** lostsorceress.zip from dragonprime-reborn.ca

## Summary
A forest special where the player meets a lost young sorceress and can help her, ignore her or rob her, each with random rewards or penalties and optional alignment changes.

## What it does
Forest event (chance 100). Choices:
- **Leave her** – no reward. With alignment active and `affect` on, alignment moves `alignneut` points toward neutral (only if currently evil or good per the alignment module's thresholds).
- **Help her** – alignment +`aligngood`. Escort her to the capital/village; roll 1–10: 40% nothing, then 10% each: 100–1000 gold, 1–3 gems, +1 max HP, +1 charm, +1 forest fight, or a Strength Potion buff (100 rounds, attack and defence x1.1).
- **Rob her** – alignment -`alignbad`. Roll 1–16 (1/16 each unless noted):
  - 1–4: empty pouch; 5: 100–1000 gold; 6: 1–3 gems.
  - Vials: +1 or -1 max HP, +1 or -1 charm, +1 or -1 forest fight, Strength Potion, or Weakness Potion (100 rounds, attack and defence x0.5).
  - 15: magic dust, roll 1–10: 20% +5–10 max HP and full heal; 10% lose 5–10 max HP (only 1 if max HP is below level x10+10); 10% +3–5 charm; 20% lose a forest fight and gain level x10 to level x100 experience; 10% lose 2 forest fights, gain the same experience range and 50 favor; 20% Berserk Rage buff (100 rounds, attack x2, defence x0.5); 10% death (lose 10% experience and all gold on hand, news entry).
  - 16: +1 grave fight and 1–5 favor.
- Settings `buff1`–`buff3` decide whether each buff survives a new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| buff1 | Strength Potion survives new day | 0 |
| buff2 | Weakness Potion survives new day | 0 |
| buff3 | Berserk Rage survives new day | 0 |
| affect | Event affects alignment (if alignment module active) | 1 |
| alignbad | Alignment lost for robbing | 1 |
| aligngood | Alignment gained for helping | 1 |
| alignneut | Alignment moved toward neutral for leaving | 1 |

## Player preferences
None.

## Hooks
- Event hook `forest` – the event, chance 100.

## Database & files
Includes `modules/alignment/func.php` with `require_once` at file load (nothing from it is actually called). Reads the alignment module's `alignment` pref and `evilalign`/`goodalign` settings.

## Notes
- The `require_once` of the alignment helper is unconditional, so the module fails with a fatal error if the alignment module's folder is not present.
- Forest fights can go negative on the "lose a forest fight" vial (no floor there, unlike the dust results).
- Robbery text includes "you have some fun with the sorceress" after beating her, which some admins may find inappropriate.
- Not translation-ready in places ("loose" for "lose" typos throughout).
