# Paypal Area Ad

`modules/ppad.php` · **Category:** Administrative · **Version:** 1.01 · **Author:** Chris Vorndran
**Requires:** None
**Source:** ppad.zip from dragonprime-reborn.ca

## Summary
Shows an admin-supplied ad snippet (for example AdSense) inside the template's PayPal/donation area on every page.

## What it does
- On every page footer it adds `<div style="text-align:center; width:Npx; overflow:auto">` + `adcode` to the `paypal` area, where N is `over-width`. Content wider than that scrolls.
- No player-facing options and no run page.

## Settings
| Setting | Description | Default |
|---|---|---|
| adcode | HTML code for the ad | (empty) |
| over-width | Width in pixels before overflow scrolling is used | 100 |

## Player preferences
None.

## Hooks
- `everyfooter` (priority 80): appends the ad to `$args['paypal']`.

## Database & files
None.

## Notes
- `adcode` is output raw by design; only admins with module-settings access can set it.
