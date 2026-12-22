# Aelia's Gem Shop

`classic-lotgd/aelia.php` · **Category:** Village · **Version:** 1.3 · **Author:** Aelia, minor update by Iori (modified by MarcTheSlayer)
**Requires:** None
**Source:** aelia.zip from dragonprime-reborn.ca

## Summary
A village shop that sells donation (lodge) points for gems, with a cap on points per dragon kill.

## What it does
- **Village nav** "Aelia's Gem Shoppe" (market section) in `aelialoc`.
- Buy 10 or 100 points at `rate` gems per point (default 2, so 20 or 200 gems). Each button appears only while the purchase keeps `thisdk` within `allowed` (default 200 per DK).
- Points go into the player's `donation` total. The purchase is logged.
- `thisdk` resets at each dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| aelialoc | Shop location | capital village |
| allowed | Points that can be bought per DK | 200 |
| rate | Gems per donation point | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| thisdk | Points bought this DK | 0 |
| totalbought | Total points bought | 0 |

## Hooks
- `village`: shop nav.
- `dragonkill`: clears `thisdk` (the hook code treats every hook other than `village` as the DK reset).

## Database & files
None.

## Notes
- The cap is enforced only by which buttons are shown; `op=pay` never checks it again. Forced navigation keeps this safe.
- This turns in-game gems into donation points, which affects the lodge economy.
