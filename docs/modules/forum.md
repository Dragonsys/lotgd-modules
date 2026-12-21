# LotGD Forum

`classic-lotgd/forum.php` · **Category:** General · **Version:** 2.000000000.2 · **Author:** CortalUX, based on a concept by Lonnyl
**Requires:** None
**Source:** forum.zip from dragonprime-reborn.ca

## Summary
A message-board forum inside the game: category parents containing forums, threads with replies, signatures, tag-lines, post counts and optional avatars, with admin tools for creating, locking, moving, deleting and pruning. It is unfinished (shows "in development" notes to forum admins) and has severe security holes: anyone, including visitors who are not logged in, can delete posts and forums and inject SQL. Do not enable it on a public server without rewriting the access checks.

## Resurrection compatibility
**Not planned for conversion.** An unfinished in-game message board, and its post form is not otherwise restricted.

## What it does
- **Links**: "LotGD Forum" nav (with "- NEW!" when there are posts newer than the player's last visit) in the village (other section), the Grotto (Actions), the Shades (Places) and the login page (Game Functions), for players with `canSee`, and for logged-out visitors when `allowBrowse` is on. A forum FAQ entry is added to the FAQ table of contents. Bios show the player's forum post count (if their `user_pcount` pref is on).
- **Browsing** (`op=list`, `threadlist`, `thread`): category parents with their forums (last post time, poster and title, read/unread/locked icons); thread list with starter, reply count and last reply; thread view with author name, avatar (needs the `avatars` module), post count, tag-line, content and signature.
- **Posting** (`op=post`): title and post form with a live colour-code preview, clickable colour codes and a code list. Replies are added to the top thread. Logged-out visitors cannot post; the post form is not otherwise restricted (see notes).
- **Admin** (players with `canCat`; their `canMod` is switched on automatically): create category parents and forums, lock/unlock forums, move all posts from one forum to another, delete a forum or category with all posts and sub-forums, prune posts older than N hours/days/weeks/fortnights/months (one forum or all), delete a thread (moderators see a delete icon on each thread).
- **Install**: creates the tables, migrates an old `logdforum` table from Lonnyl's forum if present (into "Old Threads"), and gives the installing admin `canCat`. Uninstall drops both tables and all posts.
- Install files: the forum icons are in `modules/forum/images/forum/` and must be copied to the game's `images/forum/` folder (used when the player's `user_imageuse` pref is on).

## Settings
| Setting | Description | Default |
|---|---|---|
| allowBrowse | Allow offline users to browse the forums | 1 (yes) |
| minPost | Minimum number of DKs needed to post (0 for no minimum) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| canCat | Can create/edit categories and forums | 0 |
| canSee | Can enter / post in the forum | 1 |
| canMod | Can moderate posts | 0 |
| sigBlock | Signature blocked | 0 |
| tagBlock | Tag-line blocked | 0 |
| lastView | Last forum visit (view only) | (empty) |
| user_imageuse | Use images | 1 |
| user_click | Use clickables | 1 |
| user_avatars | Show avatars in the forum | 1 |
| user_pcount | Show post count in bio | 1 |
| user_tag | Forum tag-line (60 chars max) | (empty) |
| user_signature | Forum signature (500 chars max) | (empty) |

## Hooks
- `superuser`, `village`, `footer-shades`, `index`: forum link (also updates `lastView` after browsing).
- `faq-toc`: forum help link.
- `biostat`: forum post count.

## Database & files
- Tables `forumcat` (categories/forums) and `forumposts` (posts); an old `logdforum` table is migrated and dropped on install.
- Helper files in `modules/forum/` (`forum_run.php`, `forum_categories.php`, `forum_post.php`, `forum_thread.php`, `forum_threadlist.php`, `forum_catlist.php`, `forum_navs.php`, `forum_navbar.php`, etc.).
- Icons bundled in `modules/forum/images/forum/` (cats, threads, other).
- Optional: the `avatars` module. External links in the FAQ to the icon authors' sites.

## Notes
- **Security (critical):** the module sets `override_forced_nav` and `allowanonymous`, so every query-string value is attacker-controlled and the forum can be reached without logging in.
  - `op=categories` (create, lock, move, delete, prune, `delpost`) has **no permission check at all**. Any logged-in player, and with `allowBrowse` on any anonymous visitor, can delete any post or thread (`subop=delpost&post=N&parent=yes`), delete forums with all their posts, prune every post, or create/lock forums.
  - `forumid`, `parentid`, `thread`, `post` and the POSTed form values are put into SQL unquoted and unescaped throughout (`forum_threadlist`, `forum_thread`, `forum_navbar`, `forum_post`, `forum_categories`, `forum_navs`): anonymous SQL injection.
  - Posting does not check `canSee`, the `minPost` DK limit, or whether the forum/thread is locked; those are only reflected in which icons are shown.
  - Thread titles are rendered with HTML enabled (`appoencode(..., true)` in thread lists, thread view breadcrumb and "Last Post called"), so HTML/JavaScript in a title is stored XSS. Query-string values are echoed into links and the post form's `value='$title'` unescaped (reflected XSS).
  - `forum_avatars_show()` calls `getimagesize()` on the user-supplied avatar URL, making the server fetch arbitrary URLs.
- **Install on modern MySQL fails:** the `CREATE TABLE` statements use `TYPE=MyISAM`, removed in MySQL 5.5; tables are not created and the forum page then only says a table is missing. Datetime defaults of `0000-00-00 00:00:00` also fail in strict SQL mode.
- Every new post runs `UPDATE forumposts SET newpostdate=...` on all rows, so all threads look new after any post, and the per-thread "started at" date is overwritten.
- `forum_avatars_show()` uses `$session` without `global`, so the admin "Del" avatar link never appears.
- Forum admins see a block of 2005 development notes under the navs (from `forum_navs.php`).
