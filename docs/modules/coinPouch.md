# Coin Pouch

`classic-lotgd/coinPouch.php` · **Category:** Gameplay · **Version:** 0.1.0 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
Caps how much gold a player can carry at their "pouch" size (100 gold by default), with pouch upgrades meant to be bought at the bank. The upgrade shop does not work and the cap silently destroys gold, so this is not ready to use. Written for Legend of the Blue Dragon.

## Resurrection compatibility
**Not started.** A complete rewrite would be needed, because its shop does not work and its cap destroys gold.

## What it does
- **Character stats:** moves Gold from Personal Info to Equipment Info. If the player has at least their pouch size in gold, gold is set to exactly the pouch size (anything above is lost) and shown in green.
- **Bank:** intended to offer "Upgrade Pouch (X gems)" for the next size listed in the `costs` setting (lines of `amount, gemcost, dpcost`). Following that link sets the pouch size to the amount.

## Settings
| Setting | Description | Default |
|---|---|---|
| costs | Pouch sizes, one per line: amount, gem cost, donation point cost | 100, 0, 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stage | Size of the player's coin pouch (view only) | 100 |

## Hooks
- `charstats`: enforces the gold cap and moves the Gold stat.
- `footer-bank`: upgrade nav and purchase handling.

## Database & files
None.

## Notes
- **Gold loss:** with the default pouch of 100, every page view cuts carried gold down to 100. Any gold above the cap from a fight, the bank or another module disappears without warning.
- The bank code reads `get_module_pref('costs')`, but `costs` is a setting, so the upgrade nav never appears.
- The purchase never deducts gems or donation points (the dpcost column is unused), and the message swaps the two numbers.
- `$color` and `$finished` are used before being set (notices).
