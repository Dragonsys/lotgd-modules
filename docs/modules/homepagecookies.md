# Homepage Cookie Note

`classic-lotgd/homepagecookies.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows a cookie-consent bar on the login page using an external script, with the privacy-policy link hard-coded to shinobilegends.com. Needs editing before use on any other server.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: it uses an external script and a hard-coded privacy link.

## What it does
- **Login page:** loads `cookiebar-latest.min.js` from cdn.jsdelivr.net (blocking bar, remembered 360 days) and adds a large red "Click here to revoke the Cookie consent" link.
- **Every hit / login page:** if the `cookiebar` cookie is not `CookieAllowed`, it unsets `lgi`, `template` and `language` from PHP's `$_COOKIE` for that request.

## Settings
None.

## Player preferences
None.

## Hooks
- `index` (priority 10) – outputs the consent script and revoke link.
- `everyhit` (priority 10) – hides the game cookies from `$_COOKIE` when consent is missing.

## Database & files
External script: `https://cdn.jsdelivr.net/npm/cookie-bar/cookiebar-latest.min.js`, with `privacyPage` set to a Shinobi Legends URL.

## Notes
- Change the hard-coded privacy URL (shinobilegends.com) in the script tag before using it.
- Unsetting `$_COOKIE` entries does not delete cookies from the browser, and the session cookie itself is untouched, so this is a cosmetic consent mechanism.
- Sets `override_forced_nav` although `run()` is empty; harmless.
- Reading `$_COOKIE['cookiebar']` without `isset()` raises a notice/warning when the cookie is absent.
