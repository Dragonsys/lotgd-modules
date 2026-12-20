# Thawte Seal on homepage

`classic-lotgd/thawteseal.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows a Thawte SSL "site seal" on the login (index) page when the page is served over HTTPS. Only useful if your certificate is from Thawte and the seal service still exists.

## Resurrection compatibility
**Not planned for conversion.** Loads a script from Thawte, which Resurrection refuses (nothing from other sites), and Thawte's seal service is retired.

## What it does
- On the home page (`index` hook, priority 100), if the request came in on port 443, it outputs a centred `<script>` tag that loads Thawte's seal generator.
- Nothing is shown on plain HTTP. There are no player-facing options.

## Settings
None.

## Player preferences
None.

## Hooks
- `index` (priority 100) – prints the seal script on HTTPS.

## Database & files
No tables. External URL: `https://siteseal.thawte.com/cgi/server/thawte_seal_generator.exe`.

## Notes
- Sets `override_forced_nav`, but `thawteseal_run()` is empty, so this has no effect.
- The HTTPS check is a raw `SERVER_PORT==443` test; behind a TLS-terminating proxy the seal will not appear.
- The uninstall message says "Notifier Module", a copy-paste leftover.
- Thawte's seal service has been retired (Thawte was folded into DigiCert), so the script most likely no longer loads.
