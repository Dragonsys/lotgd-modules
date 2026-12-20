# Advertising

`classic-lotgd/advertising.php` · **Category:** General · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None (banner content normally comes from the `advertising_*` provider modules)

## Summary
Framework for showing banner ads on every page, with an approval queue for user-submitted banners and a Hunter's Lodge option for players to pay donator points to opt out of ads. The user ad-purchasing part is unfinished and has serious security problems; most sites should use it only as the host for the provider modules, if at all.

## Resurrection compatibility
**Not planned for conversion.** Ad banners with no gameplay; ad code can go in the template.

**Works on Resurrection v1.1.0, with one part lost.** Framework works; external ad provider codes and remote banners are blocked by the page policy. The host can lift that block by turning the page security policy off (the `csp_mode` setting), but the policy is on by default. Details: Ad slots, approval queue and Lodge opt-out can be ported; any remote banner image/script it shows is refused by `src/Http/SecurityHeaders.php:19` unless the host turns CSP off. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- **Ad display (every page footer):** picks up to `totalads` ad slots (0–4, default 1) from the enabled banner sizes. Each size maps to a template slot: `headerad`, `navad`, `verticalad`, `bodyad`. Approved user banners with remaining impressions win by priority; banners with real start/end dates are paced evenly over their run. Otherwise a generic banner of a random enabled size is requested from other modules via the `mod_ad_banner` hook (e.g. advertising_google, advertising_amazon, advertising_splitreason). Vertical and body slots are only used when a user banner exists for them. Each ad is rendered as an iframe to `runmodule.php?module=advertising&op=getbanner`, wrapped in the `adwrapper` template.
- **Banner sizes:** 468x60 Banner, 728x90 Leaderboard, 234x60 Half Banner, 125x125 Button, 120x600 Skyscraper, 160x600 Wide Skyscraper, 120x240 Vertical Banner, 300x250 Medium rectangle, 250x250 Square, 336x280 Large Rectangle, 180x150 Small Rectangle. Each has a "Show ...?" setting (all off by default), so no ads show until at least one is enabled.
- **Opt-out (Hunter's Lodge, "Advertising Opt-out"):** logged-in players spend donator points either per impression (1000/3000/5000 impressions at `baseprice` points per 1000, default 100) or by subscription (1 month 600, 3 months 1500, 6 months 2500 points). Opted-out players see no ads.
- **Search-engine crawl copies:** if `crawldir` is set (default `crawl/`), the footer occasionally (1 in 20 hits, or when missing/older than an hour) writes a copy of the current page to that folder, prefixed with a call to `advertising_checkcrawler()` which redirects non-bot visitors to the site root. Pages marked `<!--Su_Restricted-->` are skipped.
- **Advertiser pages (About > "Advertising on this site", superusers only):** list your own banners and stats, upload an image (`op=upload`), and submit a placement (`op=buy` / `op=save`), which goes into the approval queue.
- **Approval (Superuser grotto > Mechanics > "Ad Banner Approval (n)"):** for staff with megauser or any of edit petitions/comments/donations/users/config flags; lists all banners with Approve/Deny links.
- **Click tracking:** `op=click` counts the click, logs user/IP/unique id, and redirects to the banner's link.

## Settings
| Setting | Description | Default |
|---|---|---|
| baseprice | Base CPM in donator points (per 1000 impressions for an average banner) | 100 |
| bytespp | Max bytes per pixel for uploaded banners | 2.6 |
| totalads | Total ads to show on each page (0–4) | 1 |
| crawldir | Folder for crawler page copies (trailing slash; blank disables) | crawl/ |
| banner_WxH | One per banner size listed above: show this size? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| impressions | Ad impressions served to this player | 0 |
| optout | Opt-out impressions purchased | 0 |
| optoutused | Opt-out impressions used | 0 |
| optouttill | Date through which opt-out has been purchased | install time |

## Hooks
- `everyfooter` – writes crawler copies, checks opt-out, injects ads and helper CSS/JS (skipped on the installer).
- `lodge` – adds the "Advertising Opt-out" link.
- `superuser` – adds the banner approval link with the pending count.
- `about` – adds "Advertising on this site" for approver staff.
- Provides hook `mod_ad_banner` for provider modules to supply generic banners.

## Database & files
- Tables `mod_advertising_banners` (banner definitions, impressions, clicks, approval) and `mod_advertising_log` (click log); both dropped on uninstall.
- Uploaded images are stored in `modules/advertising/` (folder is not in the repo; must exist and be writable).
- Writes page copies into `crawldir` under the game root.

## Notes
- Requires PHP 5-era functions (`split()`, `each()`); it will fatal on PHP 7/8 without patching.
- **Security:** the module sets `override_forced_nav` and `allowanonymous`, so core's allowed-nav check does not cover its ops and their URLs are directly requestable. `op=getbanner` and `op=click` put `id` from the URL straight into SQL, reachable by anyone including logged-out visitors. `op=save` inserts the POSTed `link` and `alttext` without escaping. `op=upload` keeps the uploaded file's own extension and saves it in a web-reachable folder with only a size check, so a `.php` upload could be executed. `upload`/`buy`/`save` do not check login.
- Hardening: `op=bannerapprover` also puts `id`/`approve` from the URL into SQL, but it is behind `check_su_access` (staff only).
- Hardening: the opt-out impression amount `what` is a URL parameter that is not validated (a negative value would give a negative cost). The opt-out page calls `do_forced_nav()` itself, so players can only use the offered 1000/3000/5000 links; not exploitable as written.
- `op=click` redirects to any banner's link regardless of approval (open redirect for submitted banners); `op=getbanner` serves unapproved banners by id.
- `op=save` never charges donator points (the file's TODO says purchasing is unfinished), parses `end` with `date()` instead of `strtotime()` so the end date is wrong, and always inserts a new row (editing is not implemented). `op=buy` uses `$session` before `global $session` and an uninitialised `$images`.
- The approval table header uses undefined `$Ops`; `advertising_getUploadedImages()` is unused and references an undefined `$extended`.
