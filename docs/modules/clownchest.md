# Magic Clown Chest

`classic-lotgd/clownchest.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** clownchest.zip from dragonprime-reborn.ca

## Summary
A forest event with a charm-locked chest. The player guesses the charm; the chest either rewards them, springs a trap, or releases a clown who offers a weapon or armor upgrade.

## What it does
- Forest event (weight 100). The player can guess Poison, Explosion or Decrepify, or leave.
- On a guess, there is a `clown`% chance (default 25) that a clown appears instead (see below). Otherwise there is a `success`% chance (default 40) of a reward; the guess itself makes no difference to the odds:
  - Rewards: 30% +1–5 charm, 30% +1 gem, 20% full heal, 20% +1–25 favor with Ramius.
  - Failed Poison: "Poisonous Cloud" buff, 1–2 damage to the player per round for 25 rounds.
  - Failed Explosion: hit points set to 1.
  - Failed Decrepify: attack and defense x0.75 for 25 rounds.
- **Clown**: choose the Red or Yellow box. With `success`% chance, Red gives +1 attack/weapon damage (weapon name gets a " +"), Yellow gives +1 defense/armor (armor name gets " +"); otherwise 2–200 gold.
- Leaving does nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| success | Rate of success (%) | 40 |
| clown | Rate that the Clown will show up (%) | 25 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The upgrades go into `weapondmg`/`armordef`, so they carry through core shop trade-ins in the usual way and are lost on dragon kill like normal equipment.
- The success roll is `e_rand(1,100) < success`, so actual odds are one point lower than the setting.
