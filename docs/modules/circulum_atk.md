# Circulum Vitae - Attack Rewards

`classic-lotgd/circulum_atk.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Iori, based on Circulum Vitae - Additional Turns by Oliver Brendel
**Requires:** None (needs circulum to be useful, but does not declare it)
**Source:** cv_modulepack.zip from dragonprime-reborn.ca

## Summary
A reward for the Circulum Vitae rebirth system: each time the player picks it, they get extra attack after every dragon kill or rebirth.

## Resurrection compatibility
**Not planned for conversion.** This attack reward belongs to the Circulum Vitae rebirth system, which is not being converted, add-ons included.

## What it does
- In the Secret Cave reward list it offers "Additional Attack", showing the bonus per pick, the stack limit and how often the player has chosen it. It becomes inactive once `stack` reaches `maxstack` (default 5).
- Choosing it adds 1 to `stack`.
- On the new day when the player's age is 1 (the first day after a DK or rebirth), the player gains `stack` × `atk` attack (default 2 per pick, so up to +10).

## Settings
| Setting | Description | Default |
|---|---|---|
| atk | Additional attack points awarded per pick | 2 |
| maxstack | How many times it can be stacked (1–50) | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |

## Hooks
- `circulum-items`: adds the reward to the cave list.
- `circulum-chosen`: increments `stack`.
- `newday`: grants the attack bonus at age 1.

## Database & files
None.

## Notes
- The bonus is added on top of whatever attack the player has; if the circulum reset editor is set to keep `attack`, the bonus accumulates across rebirths.
