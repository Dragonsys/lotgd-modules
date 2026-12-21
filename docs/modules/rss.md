# RSS News Feeds

`classic-lotgd/rss.php` · **Category:** General · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None

## Summary
Publishes RSS 2.0 feeds of the daily news, who's online, and Messages of the Day. Useful if you want players to follow the server in a feed reader; it is reachable without logging in.

## Resurrection compatibility
**Not planned for conversion.** It only publishes RSS feeds of the news, the online list and the message of the day.

## What it does
- Adds an "RSS News Feeds" link on the About page that leads to a description page listing the enabled feeds as links.
- Feeds are served at `runmodule.php?module=rss&feed=news|online|motd`:
  - **news**: the 10 latest news entries (translated with their stored schema).
  - **online**: every logged-in, unlocked character active within the login timeout, with level, sex, race and location.
  - **motd**: the 10 latest MoTDs with author and body.
- Optionally adds `<link rel="alternate">` tags to every page so browsers can auto-discover the feeds.
- Query results are cached for `cache_timeout` minutes; the feed's `<ttl>` tells readers how often to poll.
- If `serverurl` is not set, the module derives it from the request and saves it as a game setting (adding a trailing slash).

## Settings
| Setting | Description | Default |
|---|---|---|
| do_news | RSS feed for daily news? | Yes |
| do_online | RSS feed for who's online? | Yes |
| do_motd | RSS feed for MoTD's? | Yes |
| show_on_about | Show RSS feeds on the About page | Yes |
| include_page_meta | Link RSS feeds in the page meta data (browser auto-discovery) | Yes |
| cache_timeout | Update RSS feeds how often (minutes) | 10 |
| ttl | Feed Time to Live (minutes clients should wait between updates) | 60 |

## Player preferences
None.

## Hooks
- `everyfooter`: adds feed `<LINK>` tags to `headscript` when `include_page_meta` is on.
- `about`: adds the "RSS News Feeds" nav when `show_on_about` is on.

## Database & files
No tables. Reads `news`, `accounts` and `motd`. The description page links to a Google search for RSS information.

## Notes
- `allowanonymous` and `override_forced_nav` are set, so the feeds (including the who's-online list of character names and locations) are public.
- Channel `<pubDate>`/`<lastBuildDate>` use `$pubdate`, which is only set by the motd feed; news and online set `$pubtime` instead, so those feeds get a wrong/empty date.
- In the online feed, `$onlinecount` and `$ret` are undefined leftovers (dead code).
- The "no such feed" fallback array is malformed: `pubDate` and `link` sit outside the item array and `description` is misspelled `desription`.
- Uses `each()`, which was removed in PHP 8; the module will fatal on PHP 8+.
- Declares ISO-8859-1 encoding regardless of the server charset.
