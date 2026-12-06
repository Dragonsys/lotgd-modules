# Advertising -- SplitReason

`modules/advertising_splitreason.php` · **Category:** General · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None declared (only useful with the `advertising` module)

## Summary
Ad provider for the `advertising` module that supplies two SplitReason (merchandise store) affiliate banners.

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
