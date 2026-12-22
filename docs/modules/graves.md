# Valhalla Gravestones

`classic-lotgd/graves.php` · **Category:** Valhalla · **Version:** 1.0 · **Author:** ShadowRaven, Valhalla Modification by Kalisiin
**Requires:** valhalla (not declared; uses its `ancienthall` hook and return link)
**Source:** ValhallaTenPack.zip from dragonprime-reborn.ca

## Summary
A flavour page in the Valhalla Ancient Hall where players read a random joke epitaph. The Valhalla version of the gravestones module.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Adds "Read Gravestones" under Places in the Valhalla Ancient Hall.
- Shows one of 53 humorous epitaphs at random; "Read another gravestone" rolls again; "Return to Ancient Halls" goes to `runmodule.php?module=valhalla&location=ancienthall`.
- No rewards or costs.

## Settings
None.

## Player preferences
None.

## Hooks
- `ancienthall`: adds the Read Gravestones link.

## Database & files
None.

## Notes
- Same text as the `gravestones` module, only the hook and return link differ.
- Epitaph 18 is missing its closing `` `c ``; epitaph 35 contains a broken non-UTF-8 apostrophe.
