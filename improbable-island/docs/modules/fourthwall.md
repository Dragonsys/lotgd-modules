# The Fourth Wall

`improbable-island/modules/fourthwall.php` · **Category:** Commentary · **Version:** 2009-07-04 · **Author:** Dan Hall AKA CavemanJoe, ImprobableIsland.com
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
An out-of-character chat room reachable from every village ("Location Four"). Small and runs on stock core; only the description text is Island-specific.

## What it does
- **Village nav**: "Location Four" under the tavern heading.
- The page explains that this is a shared area for out-of-character talk, real-life chat and game help, then shows the `fourthwall` commentary section. "Back to the Outpost" returns to the village.

## Settings
None.

## Player preferences
None.

## Hooks
- `village`: adds the link.
- `moderate`: registers the `fourthwall` section as "Location Four" for the moderation page.

## Database & files
Uses the core `commentary` table (section `fourthwall`).

## Notes
- Nothing to fix; one commentary section shared by all villages.
