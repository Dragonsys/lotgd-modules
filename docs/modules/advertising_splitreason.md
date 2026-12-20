# Advertising -- SplitReason

`classic-lotgd/advertising_splitreason.php` · **Category:** General · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None declared (only useful with the `advertising` module)

## Summary
Ad provider for the `advertising` module that supplies two SplitReason (merchandise store) affiliate banners.

## Resurrection compatibility
**Not planned for conversion.** Ad banners with no gameplay; ad code can go in the template.

**Works on Resurrection v1.1.0, with one part lost.** Remote banner images blocked by page policy; images can be copied to the server instead. The host can lift that block by turning the page security policy off (the `csp_mode` setting), but the policy is on by default. Details: Hard-coded `<img src="http://www.splitreason.com/...">`; `img-src 'self'` at `src/Http/SecurityHeaders.php:19`. Plain affiliate links with local copies of the banners work. (Core file paths are in the Resurrection v1.1.0 source.)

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
