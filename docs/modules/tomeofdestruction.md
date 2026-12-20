# Tome of Destruction

`classic-lotgd/tomeofdestruction.php` · **Category:** Library Specials · **Version:** 1.0 · **Author:** shadowblack
**Requires:** library 2.73 (Chris Vorndran's library pack)
**Source:** tomeofdestruction.zip from dragonprime-reborn.ca

## Summary
A purely harmful random event in the Library: the player opens a cursed book and suffers one of ten penalties.

## What it does
- Library special event (weight 100). No choices; a roll of 1–10 picks the outcome:
  1. HP reduced to 40% of current.
  2. Lose 1–5 forest fights.
  3. Lose 5% of experience.
  4. "Weapon Curse": attack ×0.8 for 40 rounds.
  5. "Armor Curse": defense ×0.8 for 40 rounds.
  6. Lose 1–5 charm.
  7. Lose all gold on hand and 1 gem.
  8. "Bleeding": takes damage equal to the player's level each round for 20 rounds.
  9. "Stun": attack and defense ×0.8 for 20 rounds.
  10. Everything at once: all gold, 1 gem, 2 charm, 2 forest fights, HP to 20%, 10-round stun.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `library` – the cursed book, chance 100.

## Database & files
None.

## Notes
- No floors: forest fights, charm and gems can go negative (gems on a player with none).
- There is no upside, so with weight 100 it may make the Library unpopular.
