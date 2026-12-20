# FAQ for Classic Server

`classic-lotgd/faq_central_server.php` · **Category:** General · **Version:** 2.0 · **Author:** Catscradler
**Requires:** None

## Summary
Example module from the lotgd.net Classic Server that adds a "Customs on this Server" page to the FAQ. Useful as a template; the text itself is specific to lotgd.net and would need rewriting for another server.

## Resurrection compatibility
**Not planned for conversion.** It holds lotgd.net text that would have to be rewritten for any server.

## What it does
- Adds a "Customs on this Server" link to the FAQ table of contents. The page (a popup, readable while logged out) lists eight house rules (don't be a jerk, no filter evasion, no spoilers, all-ages, no chatspeak, stay in theme per area, alts must not interact, listen to staff) and links to the lotgd.net forum.
- In the newbie island village (from the `newbieisland` module's `villagename` setting), unblocks this module so the FAQ page still works there.
- Any other `op` just runs the normal forced-navigation check.

## Settings
None.

## Player preferences
None.

## Hooks
- `faq-toc` — adds the link to the FAQ contents.
- `everyhit-loggedin` (priority 24) — unblocks the module on newbie island.

## Database & files
None. Links to http://lotgd.net/forum/.

## Notes
- The page text is hard-coded and names "the Classic Server located at http://lotgd.net".
- A `pointsdesc` case (text about earning points by reporting bugs) exists in the code but its hook registration is commented out, so it never runs.
