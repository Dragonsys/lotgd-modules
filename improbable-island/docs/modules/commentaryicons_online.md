# Commentary Icons: Online Status

`improbable-island/modules/commentaryicons_online.php` · **Category:** Commentary Icons · **Version:** 2010-05-27 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Meant to show whether each poster is offline, online or nearby. All of its logic is commented out, so it currently does nothing.

## What it does
- Hooks `commentbuffer` and reads the viewer's `chatloc`, then returns the comments unchanged.
- The commented-out code would have added an Offline / Online / Nearby icon (`images/icons/onlinestatus/*.png`) to each comment based on the poster's `laston`, `loggedin` and `chatloc`.

## Settings
None.

## Player preferences
None.

## Hooks
- `commentbuffer` – no effect.

## Database & files
None. (Similar online/offline/nearby images are in `modules/commentaryinfo/`.)

## Notes
- Needs Improbable Island's commentary rewrite (`commentbuffer`, `accounts.chatloc`) even in its current empty form. No reason to enable it.
