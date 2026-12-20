# Dwellings made private

`classic-lotgd/privatedwellings.php` · **Category:** Dwellings · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (meant for the Dwellings module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Hides commentary areas that belong to dwellings, so chat inside player houses is blocked from general commentary views.

## What it does
- On `blockcommentarea`, any commentary section whose name contains "dwellings" or "coffers" is marked `block = yes`. Core then leaves those sections out wherever it lists commentary areas (for example the moderation and "all commentary" views).
- It also prints `debug($args)` on every call, which staff with debug output will see.

## Settings
None.

## Player preferences
None.

## Hooks
- `blockcommentarea`: blocks sections whose name contains "dwellings" or "coffers".

## Database & files
None.

## Notes
- The install comment says "show in the FAQ", which is a copy-paste leftover.
- The leftover `debug($args)` call runs on every hook call.
