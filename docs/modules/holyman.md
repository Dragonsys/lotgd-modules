# Holy Man

`classic-lotgd/holyman.php` · **Category:** Graveyard Specials · **Version:** 1.1 · **Author:** Shannon Brown
**Requires:** None
**Source:** holyman.zip from dragonprime-reborn.ca

## Summary
A small graveyard event: a holy man repels the dead player, costing a torment and some favour with Ramius. New players (0 dragon kills) escape unharmed.

## Resurrection compatibility
**Not planned for conversion.** A small graveyard event that only costs a torment and some favor.

## What it does
- Random graveyard event (weight 100).
- Players with at least 1 dragon kill lose 1 grave fight (if any remain) and `favourloss` favour (deathpower), not below 0.
- Players with no dragon kills just run away with no loss.
- No choices; the event ends immediately.

## Settings
| Setting | Description | Default |
|---|---|---|
| favourloss | Amount of favour to lose (1–30) | 20 |

## Player preferences
None.

## Hooks
- Event hook `graveyard` – the encounter (chance 100).

## Database & files
None.

## Notes
- Purely a penalty event; nothing to configure besides the favour amount.
