# Advertising -- Google

`classic-lotgd/advertising_google.php` · **Category:** General · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None declared (only useful with the `advertising` module)

## Summary
Ad provider for the `advertising` module that serves Google AdSense text/image ads, plus optional Google conversion tracking on the signup page. The AdSense publisher ID is hard-coded to the original author's account, so it is not usable as-is.

## Resurrection compatibility
**Not planned for conversion.** It only shows ad banners and has no gameplay, and ad code can go in the template.

## What it does
- For any banner size the advertising module requests, returns an AdSense script block for that width/height. Ad colours come from the player's chosen colour theme (25 presets such as LotGD, Mother Earth, Black Knight).
- When a new character is created, if `tracking_do` is on, outputs Google AdWords conversion tracking code using `tracking_id`, `tracking_format` and `tracking_color`.

## Settings
| Setting | Description | Default |
|---|---|---|
| tracking_do | Do conversion tracking? | 1 (yes) |
| tracking_id | Tracking (conversion) ID | (blank) |
| tracking_format | Tracking format: 1 Vertical, 2 Horizontal | 2 |
| tracking_color | Tracking colour (hex, no #) | 000000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_color | Colour theme for Google ads (25 named presets) | 333300-003300-00ff00-00cc00-00cc66 (LotGD) |

## Hooks
- `mod_ad_banner` – adds an AdSense block for the requested size.
- `process-create` – outputs conversion tracking code after account creation.

## Database & files
None. Loads `http://pagead2.googlesyndication.com/pagead/show_ads.js` and `http://www.googleadservices.com/pagead/conversion.js` (plain HTTP, legacy endpoints).

## Notes
- `google_ad_client` (`pub-9661644411942646`) and `google_ad_channel` are hard-coded; you must edit the source to use your own account.
- With the defaults (tracking on, blank ID) the signup page gets broken JavaScript (`var google_conversion_id = ;`).
- The crawl-path logic reads a `crawldir` setting from this module's own settings, which is not defined here (it belongs to `advertising`), so the crawl URL branch effectively never runs; if it were set without a trailing slash the code would write the setting back.
