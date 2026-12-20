# Navigation Demon - Test

`classic-lotgd/navdemon_test.php` · **Category:** General · **Version:** 1.0 · **Author:** CortalUX
**Requires:** navigationdemon 1.0
**Source:** navigationdemon.zip from dragonprime-reborn.ca

## Summary
A test helper for the Navigation Demon module: gives staff a page with no navigation links so they can see the demon's recovery link appear.

## Resurrection compatibility
**Not planned for conversion.** A developer test page.

## What it does
- Players with SU_EDIT_USERS see "Test out the Navigation Demon" in the village.
- The page has a header and footer only, no navs, so `navigationdemon` shows its "Summon the Navigation Demon!" link.

## Settings
None.

## Player preferences
None.

## Hooks
- `village`: test link for SU_EDIT_USERS.

## Database & files
None.

## Notes
- Only useful for testing; can stay disabled on a live server.
