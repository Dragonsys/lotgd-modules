# Cartographer

`classic-lotgd/cartographer.php` · **Category:** Maps · **Version:** 20050404 · **Author:** sixf00t4
**Requires:** None
**Source:** cartographer.zip from dragonprime-reborn.ca

## Summary
An empty village shop that other map modules plug into. On its own it only shows a description and a "Back to the Village" link.

## Resurrection compatibility
**Not planned for conversion.** No map module plugs into it, so it is not planned as a conversion. A clean-room rewrite that lets players draw maps of the game world is an idea for later.

## What it does
- Market nav "Cartographer" in `cartographerloc`.
- The page describes the map maker (`cartographername`) and calls the `maps-cartographer` hook under an "Ask for a map to" heading, where map modules add their own navs.

## Settings
| Setting | Description | Default |
|---|---|---|
| cartographername | Name of the cartographer | Runering |
| cartographerloc | Village where the cartographer appears | default village |

## Player preferences
None.

## Hooks
- `village`: shop nav.
- `changesetting`: follows a village rename.
- Provides `maps-cartographer` for map modules.

## Database & files
None.

## Notes
- Starts with the short open tag `<?`; on servers with `short_open_tag` off the file is not parsed as PHP.
- `$op` is never read from the request (undefined variable, always empty), which happens to give the intended page.
