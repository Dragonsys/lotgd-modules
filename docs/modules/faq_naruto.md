# FAQ for the Naruto Theme Server

`classic-lotgd/faq_naruto.php` · **Category:** General · **Version:** 1.0 · **Author:** Oliver Brendel, based on FAQ Central Server
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Two extra FAQ pages written for Shinobi Legends: a server rules ("customs") page and a Naruto-specific FAQ. The text is entirely about that server and would need rewriting for any other game.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): its FAQ and rules pages are entirely about that server.

## What it does
- Adds two links to the FAQ table of contents: "Customs on this Server" and "Naruto FAQ extension (with Spoilers)". Both open as popups and link back to the FAQ.
- **Customs:** eight server rules (don't be a jerk, no filter circumvention, no spoilers, all ages, no chatspeak, stay in character per area, alts must not interact, listen to staff).
- **Naruto FAQ:** Q&A about mounts, becoming Genin, the battle arena, coloured comments, friend lists, clans, PvP, dwellings, turns, the forum and donations, with Shinobi Legends place names and URLs (shinobilegends.com).
- Any other `op` just runs the normal forced-nav check.

## Settings
None.

## Player preferences
None.

## Hooks
- `faq-toc`: the two FAQ links.

## Database & files
None. Mentions `http://shinobilegends.com` and `http://forum.shinobilegends.com` in the text.

## Notes
- Sets `allowanonymous` and `override_forced_nav` so the popups open from the FAQ without login; the pages only print static text.
- One answer ("How do I become Genin?") contains a crude joke about a "nude visit to the admin"; review the text before using it on your server.
