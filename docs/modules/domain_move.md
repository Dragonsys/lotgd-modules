# Domain Has Moved Notifier

`classic-lotgd/domain_move.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
Shows a "This website has moved" page instead of the home page when visitors arrive through an old or wrong domain, with a link to the real address. Useful after moving a server to a new domain.

## Resurrection compatibility
**Not planned for conversion.** It was written for one other server's domain move.

## What it does
- On the home page, builds the requested URL from the HTTP host and request URI. If it does not match `valid_list` (when set) or does match `invalid_list` (when set), the home page is replaced with a popup-style page: "This website has moved", the admin `message`, and a link to `dest_url`.
- When an admin saves the settings, checks that `dest_url` matches `valid_list`; if not, all four settings are restored to their previous values and an error is shown.

## Settings
| Setting | Description | Default |
|---|---|---|
| valid_list | RegExp of valid domain names (if blank, all domains are valid unless they match the invalid list) | `http:\/\/(www\.)?lotgd\.net` |
| invalid_list | RegExp of invalid domain names | `http:\/\/(www\.)?logd.com` |
| dest_url | Actual value for live server | http://lotgd.net/ |
| message | Message to display (textarea, output as raw HTML) | Please update your bookmarks. |

## Player preferences
None.

## Hooks
- `header-home` — checks the domain and shows the moved page.
- `validatesettings` — validates `dest_url` against the regexes when settings are saved.

## Database & files
None.

## Notes
- Change the defaults before enabling: they point to lotgd.net, so on any other domain every home page visit shows the moved page.
- Bug: the invalid-list check on save uses `!reset` instead of `!$reset`. On PHP 7 and older this is the string "reset", so the check never runs; on PHP 8 it is an undefined-constant error.
- The URL is built as `http://host/` + `$REQUEST_URI`, so HTTPS sites and the doubled slash should be considered when writing the regex.
- `message` is output as raw HTML (admin-controlled).
