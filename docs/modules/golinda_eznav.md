# Forest Nav for Golinda

`classic-lotgd/golinda_eznav.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Eth
**Requires:** golinda (core module by JT Traub)
**Source:** golinda_eznav.zip from dragonprime-reborn.ca

## Summary
Convenience add-on for the core Golinda healer: once a player has paid Golinda for the day, the forest's normal healer link is replaced by a direct "Visit Golinda" link.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this add-on either.

## What it does
- In the forest, if Golinda's `paidtoday` pref is set, the core `healer.php` nav is blocked and **Visit Golinda** (`runmodule.php?module=golinda&op=healer`) is added under "Heal".
- Players who have not paid see the normal healer link.

## Settings
None.

## Player preferences
None. Reads `golinda`'s `paidtoday` pref.

## Hooks
- `forest`: swaps the healer link.

## Database & files
None.

## Notes
- No `golinda_eznav_run()` function is defined; the module has no pages of its own, so this is harmless.
