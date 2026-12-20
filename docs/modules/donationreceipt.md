# Donation Receipt + Thanks

`classic-lotgd/donationreceipt.php` · **Category:** Donation · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Sends an HTML "thank you" e-mail receipt to a PayPal donor. The server name, admin name and e-mail address are hard-coded for Shinobi Legends, so the file must be edited before use.

## Resurrection compatibility
**Not planned for conversion.** It is hard-coded for one server.

## What it does
- Runs when the core PayPal handler fires `donation-processed` or `donation-error`.
- Reads the PayPal IPN POST fields (`mc_gross`, `mc_currency`, `payer_email`, `payment_date`, `payment_status`, `first_name`, `last_name`, `txn_id`, `txn_type`).
- Only handles `txn_type = web_accept`. If `payer_email` is empty it writes a gamelog entry and stops.
- Builds an HTML mail ("Dear first last, thank you for your donation to Shinobi Legends ...") listing sent/received time, transaction ID, payment status and amount, plus a note for pending eChecks, and sends it with `send_email()` from `admin@shinobilegends.com`.
- No settings; to reuse, edit `$server`, `$fantype`, `$adminname`, `$adminmail`, `$sitename` and `$subject` in the code.

## Settings
None.

## Player preferences
None.

## Hooks
- `donation-processed`: sends the receipt.
- `donation-error`: sends the same receipt.

## Database & files
No tables. Uses `lib/sendmail.php` (`send_email()`) and `lib/gamelog.php`. Neither hook is fired by every core version; check that your `payment.php` provides them.

## Notes
- The receipt is also sent on `donation-error`, so a failed or unverified payment still gets a "thank you" mail with status shown. If your core fires `donation-error` for IPN posts that failed verification, anyone could POST to `payment.php` and make the server send this HTML mail to any address, with their own text in the name fields (inserted unescaped into the HTML body).
- All POST values go into the mail body without HTML escaping.
- `donationreceipt_run()` is empty.
