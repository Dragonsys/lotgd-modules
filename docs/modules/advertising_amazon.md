# Advertising -- Amazon

`classic-lotgd/advertising_amazon.php` · **Category:** General · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None declared (only useful with the `advertising` module)

## Summary
Ad provider for the `advertising` module that supplies Amazon Associates banners tagged with your tracking ID.

## Resurrection compatibility
**Not planned for conversion.** It only shows ad banners and has no gameplay, and ad code can go in the template.

## What it does
When the advertising module asks for a generic banner, this module offers five Amazon iframe banners for the 468x60 size only: a generic Amazon banner and themed ones for computer games, fantasy/sci-fi DVDs, computer hardware and fantasy/sci-fi books. Other sizes get nothing from this module. Players see it only if the advertising module's 468x60 banner size is enabled.

## Settings
| Setting | Description | Default |
|---|---|---|
| trackingid | Your Amazon Associates tracking ID | (blank) |

## Player preferences
None.

## Hooks
- `mod_ad_banner` – adds the Amazon banners to the candidate list for 468x60 slots.

## Database & files
None. Banners load from `http://rcm.amazon.com` and `http://rcm-images.amazon.com` (plain HTTP, old Amazon widget URLs that are likely no longer served).

## Notes
- Uses `each()`, which was removed in PHP 8.
- The tracking ID is inserted into the URLs without encoding (admin-supplied, so low risk).
