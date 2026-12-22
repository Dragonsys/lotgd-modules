# Rules Accept

`classic-lotgd/rulesaccept.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Seekey
**Requires:** creationaddon 3.0.1
**Source:** rulesaccept.zip from dragonprime-reborn.ca

## Summary
Forces every player to click "Accept rules" before they can use the village.

## Resurrection compatibility
**Not planned for conversion.** It requires `creationaddon`, which the coreblocker rewrite ([#294](https://github.com/Dragonsys/lotgd-modules/issues/294)) replaces, so it is left out too.

## What it does
- When `rulesaccept` is on and the player has not accepted, any village page redirects to a rules page with "Accept rules", "Read the Rules" (creationaddon's terms page in a popup) and "Preferences".
- Accepting sets `accepted` and shows a village link.

## Settings
| Setting | Description | Default |
|---|---|---|
| rulesaccept | Users have to accept the rules | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| accepted | Has accepted the rules | 0 |

## Hooks
- `village`: redirect until accepted.

## Database & files
None created.

## Notes
- `$id` is never set in the hook, so the run page queries `acctid=''` and the "reset allowednavs/output" update matches no account; it does no harm.
- Existing players also have to accept once after activation.
