# Mount DK and ID Display for Mount Editor

`classic-lotgd/mountdkdisplay.php` · **Category:** Mounts · **Version:** 1.0 · **Author:** Iori and Kickme
**Requires:** None
**Source:** mountdkdisplay.zip from dragonprime-reborn.ca

## Summary
Adds a mount's dragon-kill requirement and database ID to the list of mount features.

## What it does
When the core fires the `mountfeatures` hook for a mount, this module adds "DK" (the mount's `mountdkcost`) and/or "ID" (its `mountid`) to the feature list, depending on the two settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| booldk | Display mount DK requirement | 1 |
| boolid | Display mount ID | 1 |

## Player preferences
None.

## Hooks
- `mountfeatures` – adds the DK and ID entries.

## Database & files
None; uses core `getmount()`.

## Notes
- Calls `getmount()` twice per mount when both options are on (one extra query each). The alternative_mounts_editor module notes that this hook is SQL-heavy.
- Despite the name, the features list built by this hook is also what players see where the core displays mount features, so the ID is shown to them too.
