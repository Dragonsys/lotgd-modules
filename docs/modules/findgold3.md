# Find Gold III

`classic-lotgd/findgold3.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Robert, based on Eric Stevens' Findgold
**Requires:** None
**Source:** findgold3.zip from dragonprime-reborn.ca

## Summary
An additional (not replacement) find-gold forest event with twelve flavour texts, mostly small rewards for helping someone. Mechanically identical to Find Gold II.

## What it does
- Random event in the forest (weight 100) and while travelling (weight 20).
- Gold found is random between level x `mingold` and level x `maxgold` (defaults 10 and 50 per level).
- One of twelve messages (escorting a lost boy, scaring off a bandit, teaching a farm boy, etc.). Logged in the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold to find (multiplied by level), 0–50 | 10 |
| maxgold | Maximum gold to find (multiplied by level), 20–150 | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).
- Event hook `travel` (chance 20).

## Database & files
None.

## Notes
- Intended to run alongside findgold or findgold2, which increases how often players find gold.
