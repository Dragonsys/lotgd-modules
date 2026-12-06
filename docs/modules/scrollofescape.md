# Scroll Of Escape

`modules/scrollofescape.php` · **Category:** Lodge · **Version:** 1.1 · **Author:** Peter Corcoran
**Requires:** None
**Source:** scrollofescape.zip from dragonprime-reborn.ca

## Summary
A Lodge item meant to cost donation points: during a fight the player reads the scroll to escape to the village, at the cost of a charm point. Because of missing `global $session` lines it costs nothing.

## What it does
- **Lodge:** "Scroll of Escape (N Points each)" link; each purchase adds a scroll.
- **In fights:** while the player owns scrolls, the fight navigation shows "Scroll of Escape (N Left)", linking to `village.php?eventhandler=module-scrollofescape`.
- **Using:** one scroll is removed and the player is back in the village; the text says they lose a charm point (and, very rarely, 10 hitpoints).
- Adds a line to the lodge points description.

## Settings
| Setting | Description | Default |
|---|---|---|
| price | Price in lodge points | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| scrolls | Number of scrolls owned (declared incorrectly, see Notes) | 0 |

## Hooks
- `lodge`: purchase link.
- `pointsdesc`: description line.
- `fightnav-specialties`: escape link.
- Event hook `village`: weight 0 (only used through the escape link).

## Database & files
None.

## Notes
- **Bug:** the hook, event and run functions use `$session` without `global`, so buying does not deduct points and there is no check that the player has enough; the charm and HP losses are not applied either. Scrolls are free and unlimited.
- The prefs array is written as a list (`"scrolls","Amount..."`) instead of `key=>value`, so the pref is not properly declared.
- Escaping does not clear the stored fight.
