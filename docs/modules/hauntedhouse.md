# Haunted House

`classic-lotgd/hauntedhouse.php` · **Category:** Holidays|Halloween · **Version:** 0.1 · **Author:** KainStrider
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Halloween hub area reached from the village gates: a set of descriptive rooms with chat sections that link out to other Halloween modules (gravestones, pumpkin patch, trick-or-treat door, Casper's games). On its own it is mostly text and commentary.

## Resurrection compatibility
**Not planned for conversion.** This Halloween hub falls under my decision not to offer holiday or seasonal modules on Resurrection Enhanced.

## What it does
- **Village:** prints a line about a spooky house and adds "Haunted House" under Village Gates (every village, no date limit).
- **The Haunted Gate** – intro text; enter or run away.
- **Main hall** – commentary section `TheHauntedHouse`; links upstairs, to the cellar and the garden.
- **Garden** – commentary `hauntedgarden`; links to `gravestoneshh` (Read Gravestones) and `pumpkinhouse` (Pumpkin Patch).
- **Second floor** – link to `trickortreathh` (Knock on the Locked Door); the apple-bobbing door is commented out.
- **Cellar** – link to the left room, which offers "Speak To Casper" (`casperhh`). Other modules can add navs here via the `hhbasement-navs` hook.
- No costs, rewards or daily limits in this module itself.

## Settings
None.

## Player preferences
None.

## Hooks
- `Village` (registered with a capital V; the dohook checks `village`) – adds the nav link and a line of text.
- Provides hook `hhbasement-navs` for other modules.

## Database & files
No tables. Commentary sections `TheHauntedHouse` and `hauntedgarden`.

## Notes
- The linked modules `gravestoneshh`, `pumpkinhouse`, `trickortreathh` and `casperhh` exist in this repo and would need to be installed with it. None of them is planned for Resurrection Enhanced (`pumpkinhouse` is also incompatible: its `location` setting is rejected by the settings check); the "Halloween Party", "Corn Maze" and `applebobhh` links are commented out.
- The hook is registered as `Village`; it works only if the hook-name lookup is case-insensitive (MySQL default collation), otherwise register `village`.
- An unknown or empty `op` calls `page_footer()` without `page_header()`.
- Typo in the village text ("The is a very spooky looking ...").
