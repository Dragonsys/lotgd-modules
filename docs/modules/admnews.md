# Add News

`classic-lotgd/admnews.php` · **Category:** Administrative · **Version:** 1.2 · **Author:** Arune - Kevin Hatfield
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Lets moderators post a custom line to the Daily News.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this one, and `newnews`, which also posts staff-written news items, is not planned either.

## What it does
- Players with the Audit Moderation flag see "Add News" on the news page.
- The page has a one-line form. On submit, the news gets `"<text>" <player name> announces.`

## Settings
None.

## Player preferences
None.

## Hooks
- `news-intercept`: adds the nav.

## Database & files
Writes to `news` through core `addnews()`.

## Notes
- The run page does not check the superuser flag itself and counts on the navigation.
- `admnews_run` ends with `return($args)` on an undefined variable (harmless notice).
