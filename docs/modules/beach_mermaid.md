# Mermaid's Rock (Beach)

`classic-lotgd/beach_mermaid.php` · **Category:** incity · **Version:** 1.0 · **Author:** eph
**Requires:** Beach Resort (checked at install, not declared)
**Source:** beach.zip from dragonprime-reborn.ca

## Summary
A gem-offering shrine at the Beach Resort, based on the core forest fairy: throw a gem into the sea for a random blessing from the water dragon.

## What it does
- **Beach nav**: "Mermaid's Rock". The player can throw a gem or walk away.
- Throwing costs 1 gem, limited to `perday` gems per day. A roll of 1–25 gives:
  - 1–3: `fftoaward` extra forest fights (default 1).
  - 4: level × 20 gold.
  - 5: 2 gems.
  - 6: +1 charm.
  - 7: +`hptoaward` max HP (default 1), permanent if `carrydk` is on.
  - 8: +1 specialty level.
  - 9–11: "Water Dragon's Favour" buff (defence ×1.02, 15 rounds, survives new day).
  - 12–14: +100 hitpoints (current).
  - 15–17: level × 40 experience.
  - 18–25: nothing but thanks.
- Gems donated are counted in `gemstotal` (the code comment says other events, e.g. a Water Dragon event, may use it).
- Daily counter resets at new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| carrydk | Max hitpoints gained carry across DKs | 1 |
| hptoaward | HP given (1–5) | 1 |
| fftoaward | Forest fights given (1–5) | 1 |
| perday | Gems a player may donate per day (1–5) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| extrahps | Extra max hitpoints gained | |
| gemstotal | Gems donated overall | |
| tries | Gems donated today | |

## Hooks
- `beach`: nav.
- `newday`: resets `tries`.
- `hprecalc`: subtracts gained HP from the DK total; clears them if `carrydk` is off.

## Database & files
None.

## Notes
- Has the same top-of-file "download" snippet as the Beach module.
