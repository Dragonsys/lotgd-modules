# Proxy Blocker

`classic-lotgd/proxyblock.php` · **Category:** Administrative · **Version:** 1.1.0 · **Author:** Simon Welsh
**Requires:** None (optionally PEAR Net_DNSBL, bundled)
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Tries to stop logins from behind proxies by checking the `X-Forwarded-For` header and, on old setups, DNS blacklists. On a modern server it mostly does only the header check, which is easy to bypass and can lock everyone out if the game sits behind a reverse proxy or CDN.

## Resurrection compatibility
**Not planned for conversion.** Its proxy detection is weak and outdated.

## What it does
- Runs at login (`check-login`).
- If the remote IP or the `X-Forwarded-For` value matches an entry in `whitelist` (full IP or the first 3, 2 or 1 octets), the login is allowed.
- If `X-Forwarded-For` is present and differs from the remote IP, the login is rejected with "You appear to be coming from behind a proxy" and a redirect to `index.php`.
- If PHP has the `mhash` extension, it also queries DNS blacklists (Net_DNSBL defaults plus `proxies.dnsbl.sorbs.net`, `list.dsbl.org`, `multihop.dsbl.org`) and rejects listed IPs.

## Settings
| Setting | Description | Default |
|---|---|---|
| whitelist | IPs to always allow (comma separated; partial IPs allowed) | (see notes) |

## Player preferences
None.

## Hooks
- `check-login`: proxy/blacklist check.

## Database & files
No tables. Bundled PEAR classes in `modules/proxyblock/classes/` (Cache_Lite, HTTP_Request, Net_CheckIP, Net_DNS, Net_DNSBL, Net_Socket, Net_URL) with their `LICENSE`.

## Notes
- **Security:** `X-Forwarded-For` is client-controlled. A proxy user can simply omit it, or set it to a whitelisted IP to skip all checks, including the DNSBL lookup.
- If the game is behind a reverse proxy, load balancer or CDN that adds `X-Forwarded-For`, every login is blocked.
- The settings entry is malformed (`'...?|text'` instead of `'...,text|'`), so the field's default value is the literal word `text`.
- The fallback include path is built as `dirname(__FILE__) . 'proxyblock/classes'` (missing `/`), and it tests `class_exists('Net_DBLS')` (typo), so the bundled classes are only found if PEAR's own copy is on the include path; otherwise `new Net_DNSBL()` is a fatal error when `mhash` is available.
- `mhash` was removed in PHP 8.1, so on current PHP the blacklist part is skipped entirely. The bundled PEAR code uses `ereg`, `split`, `each()` and `create_function()` (removed in PHP 7/8). DSBL and SORBS lists have shut down.
- Accessing `$_SERVER['HTTP_X_FORWARDED_FOR']` without `isset` raises notices when the header is absent.
