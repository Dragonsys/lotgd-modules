# Circulum Vitae - Additional Turns

`classic-lotgd/circulum_giveturns.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** circulum 1.0
**Source:** circulum.zip from dragonprime-reborn.ca

## Summary
The example reward module shipped with Circulum Vitae: each pick gives the player extra forest turns every day, permanently.

## Resurrection compatibility
**Not planned for conversion.** It is the example reward for Circulum Vitae, and the rebirth system is not being converted with any of its add-ons.

## What it does
- In the Secret Cave reward list it offers "Additional Turns" (inactive once `stack` reaches `maxstack`, default 5).
- Choosing it adds 1 to `stack`.
- Every new day the player gets `stack` × `turns` extra turns (default 10 per pick, up to 50) and a message saying so.
- The circulum readme recommends using this file as the template for writing your own rewards.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxstack | How many times it can be stacked (1–10) | 5 |
| turns | Extra turns per day per pick | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |

## Hooks
- `circulum-items`: adds the reward to the cave list.
- `circulum-chosen`: increments `stack`.
- `newday`: adds the extra turns.

## Database & files
None.

## Notes
- Has an empty `run()` function.
- The default of up to +50 turns a day is large; tune `turns` and `maxstack` for your game.
