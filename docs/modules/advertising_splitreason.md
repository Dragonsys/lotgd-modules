# Advertising -- SplitReason

`classic-lotgd/advertising_splitreason.php` · **Category:** General · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None declared (only useful with the `advertising` module)

## Summary
Ad provider for the `advertising` module that supplies two SplitReason (merchandise store) affiliate banners.

## Resurrection compatibility
**Not planned for conversion.** It only shows ad banners and has no gameplay, and ad code can go in the template.

**Works on Resurrection v1.1.0, with one part lost.** The page policy blocks the remote banner images, though you can copy the images to the server instead. The host can lift that block by turning the page security policy off (the `csp_mode` setting), but the policy is on by default. The banners are hard-coded as `<img src="http://www.splitreason.com/...">`, and `src/Http/SecurityHeaders.php:19` only allows images from the site itself (`img-src 'self'`). Plain affiliate links with local copies of the banners work.

## What it does
For 468x60 banner slots only, adds two linked SplitReason banner images using your affiliate tracking ID. Other sizes get nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| trackingid | Your SplitReason tracking ID | (blank) |

## Player preferences
None.

## Hooks
- `mod_ad_banner` – adds the SplitReason banners for 468x60 slots.

## Database & files
None. Images and click-through link point to `http://www.splitreason.com/` (a defunct store).

## Notes
- Uses `each()`, removed in PHP 8.
- The first banner's image is named `460x60.gif` but displayed at 468x60.
