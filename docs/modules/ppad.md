# Paypal Area Ad

`classic-lotgd/ppad.php` · **Category:** Administrative · **Version:** 1.01 · **Author:** Chris Vorndran
**Requires:** None
**Source:** ppad.zip from dragonprime-reborn.ca

## Summary
Shows an admin-supplied ad snippet (for example AdSense) inside the template's PayPal/donation area on every page.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. It shows an ad snippet inside the template's `{paypal}` area. Resurrection removed the PayPal buttons (payments are disabled), and `page_footer()` in `lib/pageparts.php` replaces `{paypal}` with nothing on every page after the modules have run. Any HTML the module puts there is thrown away, and a third-party ad script would also be refused by Resurrection's content security policy.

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
