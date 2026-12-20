# Lodge DK Point Reset

`classic-lotgd/lodgedkpointreset.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Hunter's Lodge purchase that resets all of a player's spent dragon-kill points so they can be spent again on the next new day. The price rises with each use.

## What it does
- **Lodge:** "DK point reset (N points)" under "Resets", greyed out if the player lacks the donation points.
- **Cost:** `pointscost` × (times used + 1), so 500, 1000, 1500 … by default.
- The page shows the current distribution of DK points (attack, defence, hitpoints, forest fights and the Shinobi Legends extra stats str/int/wis/dex/con), then asks for confirmation.
- **Confirm:** spends the points, increments `resets` and calls the core `ServerFunctions::resetAllDragonkillPoints()` for the player. Points are re-spent on the next new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| pointscost | Donation points for one reset (0–1000, step 50) | 500 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| resets | How often the user used it | (empty) |

## Hooks
- `lodge` – adds the purchase link.
- `pointsdesc` – handled in the code but not registered (commented out in install).

## Database & files
Needs core `lib/serverfunctions.class.php` with `ServerFunctions::resetAllDragonkillPoints()`; that file is not part of every 1.1.x release.

## Notes
- The confirm step does not re-check available donation points; it relies on the lodge link only being active when affordable.
- An expired time-limited offer (December 2008) remains as commented-out code.
