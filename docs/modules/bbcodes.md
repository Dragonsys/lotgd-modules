# BBCodes

`classic-lotgd/bbcodes.php` · **Category:** Exclusive · **Version:** 0.0.1 · **Author:** MarcTheSlayer, for Contessa
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Lets staff and selected players use BBCode tags (bold, underline, overline, italic, strike, blink, links) in commentary. Everyone else has the tags stripped when posting.

## What it does
- **Posting**: if the poster lacks the `SU_GIVES_YOM_WARNING` superuser flag and the `allow` pref, the tag strings (`[b]`, `[url=` etc.) and every `]` character are removed from the comment.
- **Viewing**: all commentary lines are converted: `[b]`, `[u]`, `[o]`, `[i]`, `[s]`, `[f]` (blink) become styled spans; `[url]x[/url]` and `[url=x]text[/url]` become links opening in a new window.
- The settings page shows only a note listing the tags.

## Settings
None (only a README note).

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allow | Can this player use BBcodes? | (empty) |

## Hooks
- `commentary`: strips tags for users not allowed to use them.
- `viewcommentary`: converts tags to HTML.

## Database & files
None.

## Notes
- The note says users who can edit users or comments or post MOTDs may use the tags, but the code only checks `SU_GIVES_YOM_WARNING`.
- URLs are inserted into `href` without any check, so an allowed user can post `javascript:` links or break out of the attribute. Only give the `allow` pref to trusted players.
- Stripping removes every `]` from normal players' comments, not just tags.
- The URL patterns are listed twice (harmless duplicates).
