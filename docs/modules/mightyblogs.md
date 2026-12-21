# MightyE Blogs Public Release

`classic-lotgd/mightyblogs.php` · **Category:** General · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None (uses core `lib/spell.php`, `lib/nltoappon.php`, `lib/datetime.php`)

## Summary
A simple staff/news blog inside the game. Users flagged with the `canblog` pref can write HTML blog posts that everyone, including logged-out visitors and dead players, can read.

## Resurrection compatibility
**Not planned for conversion.** A blog with SQL injection in its post form and unrestricted HTML; the game's news and message of the day cover this.

## What it does
- Adds a blog nav (title and hotkey from settings, default "MightyBlogs" / `#`) to the village "other" section, the Shades footer and the login page. The nav is bold when a post newer than the player's last read exists.
- **View:** shows posts from the last 7 days (max 15), a month calendar with links to days that have posts, and a "Browse by Author" nav listing each author and when they last posted. Each view by someone other than the author increments the post's hit counter.
- **Write:** players with `canblog` get "Add a blog". The form has Preview and Save; preview runs a spell check against the dictionary file in `words` and underlines unknown words. Any HTML is allowed. Bare URLs become links, `<a>` tags get `target="_blank"`, and `<tangent>...</tangent>` becomes a click-to-expand section. The blogger's `blogsig` is appended to new posts.
- Authors see Edit / Delete links on their own posts.
- While editing, a hidden iframe calls `op=keepalive` every 30 seconds to keep the author's session from timing out.

## Settings
| Setting | Description | Default |
|---|---|---|
| blogtitle | Title of the blog section | MightyBlogs |
| blogkey | Hot key for blog nav | # |
| lastblog | Last time any blog was posted | 0000-00-00 00:00:00 |
| words | Path to words dictionary file | /usr/share/dict/words |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lastblog | Last time user read blog | 0000-00-00 00:00:00 |
| canblog | User can blog | 0 |
| blogsig | Blog signature | (blank) |

## Hooks
- `village` — adds the blog nav under the "other" section.
- `footer-shades` — adds the blog nav in the Shades.
- `index` — adds the blog nav on the login page.

## Database & files
- Creates table `mod_mightyblogs` (blogid, author, date, subject, body, hits; indexes on date and author) via `synctable`. Uninstall drops it and all posts.
- `allowanonymous` is true, so `runmodule.php?module=mightyblogs` is reachable without logging in.

## Notes
Security problems; only give `canblog` to trusted users:
- `op=save` does not check authorship. The edit form carries the post id in a hidden `blogid` field, so a blogger can change it and overwrite any other author's post. (Edit/Delete links are only offered to the author, and "Add a blog" only to `canblog` users.)
- The posted `blogid`, `body` and `subject` go into SQL with no escaping in the module (SQL injection via the form).
- All HTML is allowed in posts (XSS by design).
- When filtering by `day` without an author, the WHERE clause starts with `AND` and the query fails.
- Uses `split()` and `each()`, removed in PHP 7 / PHP 8, so it will not run on modern PHP.
- The source file is not UTF-8 (separator characters in the post header are Windows-1252).
