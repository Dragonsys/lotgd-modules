# Beach Resort

`classic-lotgd/beach.php` · **Category:** incity · **Version:** 1.0 · **Author:** eph, based on Dark Alley by Spider
**Requires:** None
**Source:** beach.zip from dragonprime-reborn.ca

## Summary
A beach location in one village that other modules can add shops, activities and random events to. On its own it is only a description page; Mermaid's Rock and the Sandcastle Contest from the same archive add content.

## What it does
- **Village nav** (tavern section): "Beach Resort", only in the village set in `beachloc`.
- The beach page shows a description and a "village" return link.
- On entry (not when scrolling commentary) it runs random events of type `beach` with `specialchance` percent (default 15).
- Follows village renames.

## Settings
| Setting | Description | Default |
|---|---|---|
| specialchance | Chance for something special at the beach (0–100) | 15 |
| beachloc | City with the beach | game's main village name |

## Player preferences
None.

## Hooks
- `village`: beach nav.
- `changesetting`: updates `beachloc` when the village is renamed.

Provides hooks `beach` (navs) and `beach-desc` (description text), and event type `beach`.

## Database & files
None.

## Notes
- The file starts with a "download" snippet: requesting `modules/beach.php?op=download` directly prints the module source. It reads `$_GET['op']` on every load (notice when unset).
