# New Homepage

`classic-lotgd/homepage.php` · **Category:** Miscellaneous · **Version:** 0.0.1 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
An unfinished stub from Legend of the Blue Dragon meant to replace the login page with a custom home page and count visits, logins and sign-ups. Only the module info and hook registration exist. Do not enable it.

## Resurrection compatibility
**Not planned for conversion.** An unfinished stub that does nothing.

## What it does
Nothing. The comments describe intended behaviour: count home page views, show POST error messages, restrict navigation on the home page to account creation, the warrior list and link exchange, and count logins, logouts and account creations.

## Settings
All are view-only counters that nothing ever updates.

| Setting | Description | Default |
|---|---|---|
| (unnamed) | Amount of views | 0 |
| (unnamed) | Registration total | 0 |
| (unnamed) | Total clickthrus before account creation | 0 |
| (unnamed) | Total clickthrus before signing in | 0 |
| (unnamed) | Sign in count | 0 |
| (unnamed) | Logout count | 0 |

## Player preferences
None.

## Hooks
Registered but unhandled (there is no `homepage_dohook()`):
- `index`
- `player-login`
- `player-logout`
- `process-create`

## Database & files
None.

## Notes
- The settings array has no keys (plain list entries), so the settings get numeric names 0–5.
- No `_dohook` or `_uninstall` function. With the module active, the core tries to call the missing `homepage_dohook` on the home page and on every login, logout and account creation. `player-login`/`player-logout` are not stock 1.1.x hooks.
