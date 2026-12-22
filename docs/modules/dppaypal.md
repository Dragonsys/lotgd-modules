# DP PayPal Button

`classic-lotgd/dppaypal.php` · **Category:** Administrative · **Version:** 1.1.0 · **Author:** Simon Welsh
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Adds an extra PayPal donation button to the page footer. The recipient account and payment callback are hardcoded to the DragonPrime developers, so as shipped the money does not go to your server.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. It adds a PayPal donate button, but payments are disabled and the PayPal area is always emptied. The module writes into the footer's {paypal} slot, which the Resurrection v1.1.0 source replaces with an empty string (`lib/pageparts.php:301-304`), and PayPal and payment handling are removed there (`docs/CHANGES-FROM-1.1.2.md:19`).

## What it does
- On every page, adds a PayPal "Donate" form to the footer's PayPal area, with the character name as item name and `login:host/URI` as item number, in USD, using the image `modules/dppaypal/paypal.gif`.

## Settings
None.

## Player preferences
None.

## Hooks
- `everyfooter` – adds the PayPal form.

## Database & files
- `modules/dppaypal/paypal.gif` – button image. `._paypal.gif` is a macOS metadata file and can be deleted.
- External: posts to `https://www.paypal.com/cgi-bin/webscr`; PayPal is told to notify `http://dragonprimelogd.net/payment.php`.

## Notes
- **Important:** the `business` (recipient) address `derbugmeister@shaw.ca` and the `notify_url` are hardcoded. Donations go to that account and your server's payment log is never notified. Edit both before enabling, or do not use it.
- The request URI is placed into the form's hidden field without HTML escaping.
- The file has no closing `?>` (harmless).
