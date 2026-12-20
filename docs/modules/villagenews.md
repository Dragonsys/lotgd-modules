# Village News

`classic-lotgd/villagenews.php` · **Category:** PQcomp · **Version:** 1.05 · **Author:** Lonny Luberts, modified by Oliver Brendel
**Requires:** None
**Source:** villagenews98.zip from dragonprime-reborn.ca

## Summary
Shows the latest few news lines in the village description, and optionally on the login (home) page.

## What it does
- In every village description, players who have not turned it off see "Latest News" with the newest `newslines` entries (default 4), separated by dashes.
- Players can turn this off with the `user_villnews` preference.
- If `showhome` is 1 the same list appears above the login form on the home page; if 2, below it.

## Settings
| Setting | Description | Default |
|---|---|---|
| showhome | Show news on home page (0 No, 1 Above Login, 2 Below Login) | (none, acts as 0) |
| newslines | Number of news lines to show | 4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_villnews | Display latest news in the village | 1 |

## Hooks
- `village-desc`: news in the village.
- `index`: news above the login form.
- `footer-home`: news below the login form.

## Database & files
Reads the core `news` table.

## Notes
- Uses `while (list() = each())`, which was removed in PHP 8; on PHP 8 the news display fails for any news line that has arguments.
- After the village block it switches the translation schema to `user` instead of restoring the previous one.
- If fewer news rows exist than `newslines`, empty lines are printed for the rest.
