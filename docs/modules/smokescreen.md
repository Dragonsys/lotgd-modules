# Smoke Screen

`classic-lotgd/smokescreen.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
A Hunter's Lodge item bought with donation points: smoke ampules that weaken an enemy for one fight or let the player escape Lonestrider's thieves (`thieves` module).

## What it does
- **Lodge**: "Buy a Smokescreen (`cost` points)" (default 100). J. C. Petersen offers one ampule; Yes spends the points and adds one ampule. Without enough points he refuses. The lodge points list describes the item.
- **In battle**: while the player has ampules and no smoke buff is active, a "Diversion" nav "Create smokescreen (N ampules left)" appears. Using it spends an ampule; with a fail chance of `chancefail` (default 20%) it is a dud, otherwise the enemy gets 0.9× attack, 0.9× defence and 0.95× damage for the rest of the fight.
- **Thieves forest event**: if the `thieves` module is active and the player is in its encounter (and is not an Elf protected by thieves' `elffriend` setting), a "Create smokescreen" nav appears. Throwing it spends an ampule; on success (100 − `chancefail`%) the player escapes back to the forest, otherwise they must stand and fight.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Smokescreen cost in donation points | 100 |
| chancefail | Chance that the smokescreen will not work (%) | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hassmoke | Number of smokescreens the player has | 0 |

## Hooks
- `pointsdesc` – lodge points description.
- `lodge` – purchase nav.
- `fightnav-specialties` – battle nav.
- `apply-specialties` – uses the ampule in battle (`skill=smoke`).
- `footer-forest` – escape nav during the thieves event.
- `battle-victory`, `battle-defeat` – registered but not handled.

## Database & files
None. Logs escape attempts with `debuglog`.

## Notes
- Works with the `thieves` module (in this repo) for the escape option.
- The "Yes" purchase step does not check donation points again, because the Yes link is only offered after the check has passed.
- The battle fail roll uses `e_rand(1,100) < chancefail` (19% at the default) while the thieves roll uses `>` (20%), a small inconsistency.
