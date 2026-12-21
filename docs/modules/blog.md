# MightyE Blog

`classic-lotgd/blog.php` · **Category:** General · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
A staff blog ("MightyBlogs") readable from the village, the shades and the login page, with a calendar, per-author browsing, hit counts and HTML posts. It was private code from lotgd.net and has serious security problems for logged-out visitors; do not enable it on a public server without fixing them.

## Resurrection compatibility
**Not planned for conversion.** A staff blog with serious security holes for logged-out visitors; the game's news and message of the day cover this.

## What it does
- Nav "MightyBlogs" in the village (other section), the shades and the login page; shown bold when there is a post newer than the player last read.
- The blog page shows posts from the last 7 days (max 15), a month calendar in the nav column (days with posts are links), "Browse by Author" links and a hit counter per post (your own views are not counted).
- Players with the `canblog` pref get "Add a blog": a subject/body form with Preview and Save. Preview runs a spell check against a word list file and marks unknown words. Body HTML is allowed, URLs become links and `<tangent>...</tangent>` becomes a click-to-show block. The user's `blogsig` is appended to new posts.
- Authors see Edit and Delete links on their own posts.
- The edit form contains a hidden 1-pixel iframe that refreshes every 30 seconds to keep the author logged in while writing.
- Optional `remote` setting reads blogs from another server's database (via `db_query_remote`).

## Settings
| Setting | Description | Default |
|---|---|---|
| lastblog | Last time any blog was posted | 0000-00-00 00:00:00 |
| remote | Address of a remote server where blogs are hosted | (empty) |
| words | Path to words dictionary file | /usr/share/dict/words |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lastblog | Last time user read blog | 0000-00-00 00:00:00 |
| canblog | User can blog | No |
| blogsig | Blog signature | (empty) |

## Hooks
- `village`, `footer-shades`, `index`: MightyBlogs nav (and, with `remote`, fetches the newest remote post date).

## Database & files
- Creates table `mod_blog` (blogid, author, date, subject, body, hits); uninstall drops it.
- Uses `lib/spell.php` and `db_query_remote()`, which were part of the lotgd.net code base this came from and may not exist in your core; the spell check and remote mode fail without them.

## Notes
- **Security:** the module sets `allowanonymous`. Core forced navigation is not applied to logged-out visitors, so for them every query string and form is accepted:
  - `op=del&id=N` deletes any post with no author or permission check.
  - `op=save` with a posted `blogid` updates any post's subject and body (HTML allowed, so stored XSS).
  - `id`, `author`, `day` and the POST fields go into SQL unescaped (SQL injection; POST values are injectable for logged-in bloggers too on PHP 5.4+).
- Logged-in players are protected by forced navigation; only `canblog` users and authors get edit/delete links.
- `while (list() = each())` is used twice; `each()` was removed in PHP 8.
- Filtering by day without an author builds `" AND date..."` with no `WHERE`, so that SQL fails.
- The tangent link has two `onClick` attributes; the first (`return false`) wins, so tangents never open.
