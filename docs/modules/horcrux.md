# Horcrux

`classic-lotgd/horcrux.php` · **Category:** PvP · **Version:** 1.01 · **Author:** Nicholas Moline, bugfix by ShadowRaven
**Requires:** alignment (any version)
**Source:** Horcrux.zip from dragonprime-reborn.ca

## Summary
Evil players who win enough PvP fights gain horcruxes, each of which automatically brings them back to life once when they die.

## What it does
- **Earning:** each PvP win while the player's alignment is at or below `minimumali` counts toward `killnum`. On reaching it the player gains a horcrux (up to `maxhorcri`), the counter resets and alignment drops by `loseali`.
- **Using:** whenever a player with a horcrux views the Shades or the Graveyard, they are redirected to a "Horcrux Revival" page that uses one horcrux and offers "Continue" to `newday.php?resurrection=true`. This happens automatically; the player cannot save it.
- On the next new day after a revival, +100 favour is given back (to cancel the favour the resurrection costs).
- Character stats show "Horcruxes" under Equipment Info for players at or below `minimumali`; bios show "Has a Horcrux available".

## Settings
| Setting | Description | Default |
|---|---|---|
| maxhorcri | Maximum number of horcruxes a person can have | 10 |
| minimumali | Alignment must be at most this to gain/see horcruxes | 0 |
| loseali | Alignment lost per new horcrux | 100 |
| killnum | PvP kills needed for a horcrux | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| num | Number of horcruxes | 0 |
| killed | PvP kills in the current sequence | 0 |
| used | Used a horcrux (pending favour refund) | 0 |

## Hooks
- `footer-shades`, `footer-graveyard` – redirect to revival.
- `biostat` – bio line.
- `battle-victory` – PvP kill counting.
- `charstats` – horcrux count.
- `newday` – favour refund.

## Database & files
None. Reads/writes the `alignment` module's `alignment` pref.

## Notes
- Horcruxes are used even if the player's alignment later rises above `minimumali`.
- "Sequential" kills are never reset by dying, so the counter is really a running total.
- The revival output lacks a space ("You have1 horcrux").
