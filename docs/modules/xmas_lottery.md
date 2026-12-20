# Christmas Lottery

`classic-lotgd/xmas_lottery.php` · **Category:** Village · **Version:** 0.1.0 · **Author:** Davy Bowes
**Requires:** None
**Source:** lotgd-archivist/smok (modules)

## Summary
An empty placeholder for a Christmas lottery. It adds an "XMAS!" village link to a page that only says "It's a lottery, yeah." with the player's name, and it can leave players stuck in an event state. Do not enable.

## Resurrection compatibility
**Not planned for conversion.** An empty placeholder ("It's a lottery, yeah.") that can leave players stuck in an event.

## What it does
- **Village** (market section): "XMAS!" nav to the module page.
- **Page**: "It's a lottery, yeah. <name>", a "Refresh" nav and a village link. No lottery logic exists.
- Visiting the page sets `specialinc` to `module:xmas_lottery`; it is only cleared for `op=run`, which no link offers.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – "XMAS!" nav.

## Database & files
None.

## Notes
- Because `specialinc` stays set and `xmas_lottery_runevent()` is empty, the next village or forest page will try to continue this "event" and can show an empty page without the normal navs until an admin clears the player's `specialinc`.
- The `runevent` stub has no event hooks registered.
