# GraveStones - Haunted House

`classic-lotgd/gravestoneshh.php` · **Category:** Shades · **Version:** 1.0 · **Author:** ShadowRaven - Edited by KainStrider
**Requires:** None declared (links back to the `hauntedhouse` module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A flavour page that shows a random humorous epitaph. Linked from the Shades and from the Haunted House gardens.

## Resurrection compatibility
**Not planned for conversion.** I decided not to offer holiday or seasonal modules on Resurrection Enhanced, and this one belongs to that group.

## What it does
- Adds "Read Gravestones" under Places in the Shades; the `hauntedhouse` module's spooky garden also links here.
- Each visit shows one of 64 joke epitaphs at random ("I told you I was sick!" and the like). "Read another gravestone" picks a new one.
- Players with HP above 0 get "Return to Haunted Gardens" (`hauntedhouse`); others get "Return to the Shades".

## Settings
None.

## Player preferences
None.

## Hooks
- `shades`: adds the link.

## Database & files
None.

## Notes
- No game effect.
- Some epitaphs appear twice in the list, and the Pillsbury Dough Boy entry is missing its closing centre code.
- Without the `hauntedhouse` module the "Return to Haunted Gardens" link is broken.
