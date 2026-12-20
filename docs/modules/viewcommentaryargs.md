# Additional Commentary Args

`classic-lotgd/viewcommentaryargs.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
A helper for other modules from Legend of the Blue Dragon: it enriches each commentary line passed through the `viewcommentary` hook with the comment's id, raw text, date, section and author details. It has no visible effect on its own and adds two database queries per displayed comment.

## Resurrection compatibility
**Not planned for conversion.** A Legend of the Blue Dragon helper with no effect of its own, and no module in this repo reads the details it adds.

## What it does
- Remembers the current commentary section from the `blockcommentarea` hook.
- For each comment line (`viewcommentary`, priority 1 so it runs first):
  - extracts the author's account id from the `bio.php?char=…&ret` link in the rendered line and looks up their login and name (cached for a day);
  - strips the name, "says" text, `/me`, colons and tags from the rendered line and searches `commentary` for a comment in this section whose text matches those characters in order (`LIKE '%a%b%c%'`);
  - replaces the hook args with `commentline`, `section`, `commentid`, `comment`, `author_acctid`, `author_login`, `author_name` and `date` for modules running later.

## Settings
None.

## Player preferences
None.

## Hooks
- `blockcommentarea` – stores the current section.
- `viewcommentary` (priority 1) – adds the extra args.

## Database & files
Reads `accounts` and `commentary`. No tables.

## Notes
- The comment is matched by text, not id, so the first matching comment in the section is returned; repeated or similar comments get the wrong id and date. The wildcard `LIKE` query cannot use an index and runs for every displayed comment.
- If the rendered line has no bio link (e.g. system or game messages), `$acctid` is empty and the account query is invalid SQL; `explode()` with an empty name is a fatal error on PHP 8.
- The section is put into SQL unescaped; it comes from core code, not players.
- Only useful together with a module that reads the extra args; nothing in this module displays them.
