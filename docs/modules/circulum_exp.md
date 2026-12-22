# Circulum Vitae - Experience Bonus

`classic-lotgd/circulum_exp.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Iori, based on Circulum Vitae - Additional Turns by Oliver Brendel
**Requires:** None (needs circulum to be useful, but does not declare it)
**Source:** cv_modulepack2.zip from dragonprime-reborn.ca

## Summary
A reward for the Circulum Vitae rebirth system that permanently raises the experience gained from creatures by a percentage per pick.

## Resurrection compatibility
**Not planned for conversion.** The experience reward is one of the Circulum Vitae add-ons, and I'm leaving the whole rebirth system unconverted.

## What it does
- In the Secret Cave reward list it offers "Additional Experience" (inactive once `stack` reaches `maxstack`, default 5).
- Choosing it adds 1 to `stack`.
- On every creature encounter, the creature's experience is multiplied by 1 + `stack` × `exp`/100 (default +10% per pick, up to +50%). A negative `exp` reduces experience.

## Settings
| Setting | Description | Default |
|---|---|---|
| exp | Extra experience (%) per pick; may be negative | 10 |
| maxstack | How many times it can be stacked (1–50) | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |

## Hooks
- `circulum-items`: adds the reward to the cave list.
- `circulum-chosen`: increments `stack`.
- `creatureencounter`: scales `creatureexp`.

## Database & files
None.

## Notes
- `creatureencounter` fires for any creature that goes through the core encounter hook, not only forest fights.
