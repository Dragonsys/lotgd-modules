# Forest Chat

`improbable-island/modules/forestchat.php` · **Category:** Experimental · **Version:** 2009-09-02 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Adds a commentary area to the forest ("Jungle" on the Island) so players near the same city can chat. Small and runs on stock core.

## What it does
- **Forest nav**: "Chat with nearby contestants" under a "Lonely?" heading.
- The page shows a commentary section named `forest-` plus the first 10 characters of the player's location, 25 comments per page, and a link back to the forest.

## Settings
None.

## Player preferences
None.

## Hooks
- `forest`: adds the chat link.

## Database & files
Uses the core `commentary` table (sections `forest-<location>`).

## Notes
- Cities whose names share the same first 10 characters share one chat section.
- The section is not registered with the `moderate` hook, so it may not be listed in the commentary moderation page.
