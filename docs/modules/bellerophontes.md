# Bellerophontes' Turm

`classic-lotgd/bellerophontes.php` · **Category:** Forest Specials · **Version:** 1.5 · **Author:** Oliver Wellinghoff
**Requires:** None (uses alignment if active)
**Source:** bellerophontes098.zip from dragonprime-reborn.ca

## Summary
A long German-language forest event: the player tries to reach the tower of the Greek hero Bellerophon and then chooses how to approach it. Rewards (stats, gold, gems, max HP) and frequent deaths. Text is German only.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** Its settings-validation hook never fires; the event itself is unaffected. Details: Registers `validatesettings`, which Resurrection no longer fires (`docs/MODULE-AUTHOR-GUIDE.md:599`, typed settings editor replaced it). (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- Forest event, weight 100. Choose to follow the path or turn off.
- **Reaching the tower** costs forest fights: 60% chance to arrive after losing 1–5 turns; otherwise a second fork where turning off costs 1 turn and continuing either fails (lose all turns, gain 4–8% experience scaled by remaining turns, possibly lose 20% HP) or arrives (lose all turns).
- **At the tower** (each option rolls once):
  - **Knock**: 3/13 killed by the door (lose gold and 3% exp); 7/13 nobody home; 1/13 +1 defence; 2/13 +1 attack.
  - **Call up to the balcony**: 3/11 killed by an orc; 3/11 nothing; 2/11 +3% exp and (400–900) × level gold; 2/11 2–3 gems plus a village commentary/news line; 1/11 +1 max HP.
  - **Steal the bag** (−5 alignment): 2/12 left with 1 HP but +4% exp; 6/12 die (lose gold, 5% exp); 2/12 (1000–2300) × level gold and +3% exp; 2/12 +15% exp.
  - **Open the door**: 2/10 killed; else enter: 5/10 +1 max HP and +5% exp (−5 alignment), 2/10 killed, 3/10 +8% exp and −2 charm.
  - **Climb the ivy**: 5/10 die, 5/10 +2 charm and +1 attack.
  - **Rest**: 3/10 +4–9 turns, 2/10 +30 gold, 3/10 robbed of all gold, 2/10 +3 max HP.
  - **Leave**: nothing.
- Deaths set the player dead, take all gold and post a news line.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.
- `validatesettings` is registered but the module has no dohook function.

## Database & files
None. Injects village commentary in some outcomes.

## Notes
- The "inside the tower, lose half your gold" outcome only says so: `$session['user']['gold']*0.50;` has no effect.
- `align()` is called without loading `modules/alignment/func.php`, so with alignment active the steal/open outcomes fail unless another module already loaded it.
- Uses bare constants (`$session[user][experience]`, `$session[user][sex]`), fatal on PHP 8.
- With weight 100 the event is common; many outcomes are deadly.
