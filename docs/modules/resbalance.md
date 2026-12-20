# Resurrection Balance Protection

`classic-lotgd/resbalance.php` · **Category:** Underworld · **Version:** 1.1 · **Author:** Lisstrielle
**Requires:** None
**Source:** resbalance.zip from dragonprime-reborn.ca

## Summary
Adds penalties to the new day a player gets when resurrected by Ramius: lost forest fights and, optionally, no visit to the training master that day. Several settings are not used and the module crashes on PHP 8.

## What it does
On a resurrection new day (`resurrection` flag in the `newday` hook args) the player sees "Your mojo is blocked..." and:
- **Forest fights:** if the player has at least `dkff` dragon kills (default 3), they lose `ffpenalty` (default 6) + random(1, dragonkills/`dkilldiv`) + random(1, resurrections) turns, not below 0.
- **Travel:** if the cities module is active it prints a travel loss of `trpenalty` + random(1, resurrections), but no travel is actually removed.
- **Master:** if `masterlimit` is on and the player has at least `dkmaster` dragon kills (default 1), `seenmaster` is set so the player cannot challenge their master until the next normal new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| ffpenalty | Base forest-fight penalty for a resurrection | 6 |
| dkff | Dragon kills before the forest-fight penalty applies | 3 |
| multbydkill | Multiply the penalty by dragon kills (not used) | 1 |
| dkilldiv | Divider for the dragon-kill part of the penalty | 3 |
| trpenalty | Travel penalty for a resurrection (display only) | 6 |
| dktr | Dragon kills before the travel penalty applies (not read) | 15 |
| masterlimit | Restrict master sessions to system new day | 1 |
| dkmaster | Dragon kills before the master restriction applies | 1 |
| suapply | Apply to superusers (not used) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenmaster | Copy of the player's seenmaster flag (written but never read) | 0 |

## Hooks
- `newday`: applies the penalties on a resurrection.
- `shades`: copies `seenmaster` into the module pref.

## Database & files
None.

## Notes
- **PHP 8:** the debug line contains `$tr.penalty`, i.e. an undefined constant `penalty`, which is a fatal error on PHP 8 every time a player is resurrected.
- `$dktr` is never loaded from settings, so the travel message shows for everyone when cities is active; the travel loss itself is never applied.
- `multbydkill` and `suapply` are not used. The `shades` hook uses undefined variables, so its condition only depends on `masterlimit`.
- The debug text reports "Restricted Master: Yes" when it was not restricted (inverted).
