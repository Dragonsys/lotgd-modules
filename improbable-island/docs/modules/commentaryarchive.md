# Commentary Archive

`improbable-island/modules/commentaryarchive.php` · **Category:** Social · **Version:** 2009-09-29 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A donator perk that exports the whole commentary section the player is in as a standalone HTML page, for archiving role-play sessions.

## What it does
- In commentary areas, players with at least 1000 donation points see "Export Commentary to HTML", which opens a popup.
- The popup explains how to save the output and shows a textarea containing a full XHTML document: Improbable Island's colour CSS and every comment in the player's current section (`chatloc`) from the first to the last, each as "date: name: comment".
- Comments by locked accounts are left out.
- Players without 1000 donation points are told it is donators-only because of server load; players not in a chat area are told so.

## Settings
None.

## Player preferences
None.

## Hooks
- `commentaryoptions` – adds the export link for donators.

## Database & files
Reads `commentary`, `accounts` and `clans`.

## Notes
- Needs Improbable Island core: the `commentaryoptions` hook, the `accounts.chatloc` field and `comment_sanitize()`. Stock 1.1.x has none of these.
- Sets `override_forced_nav` so the popup can open, but it takes no query parameters; the section comes from the player's own session, and the donation check is repeated in the run function. No security issue found.
- The query has no LIMIT; exporting a large section is slow, as the page text admits.
- `debug($args)` refers to an undefined variable.
