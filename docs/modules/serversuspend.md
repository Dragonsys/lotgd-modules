# Server Maintenance Suspension

`classic-lotgd/serversuspend.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
A maintenance switch: while active, the game is closed to everyone except superusers with module-management or megauser rights. Activate it before upgrades and deactivate it afterwards.

## What it does
- On every page hit, non-privileged users get a "Down for Maintenance" popup page with a link to retry, and nothing else runs.
- `home.php`, `index.php`, `login.php` and `installer.php` stay reachable (with a banner) so superusers can log in.
- Superusers with `SU_MANAGE_MODULES` or `SU_MEGAUSER` see a red banner reminding them to deactivate the module, and can play/administer normally.
- There is no setting; the module is on when active and off when deactivated.

## Settings
None.

## Player preferences
None.

## Hooks
- `everyhit`: blocks the request or shows the banner.

## Database & files
None.

## Notes
- The retry link writes `$_SERVER['REQUEST_URI']` into an `href` without escaping, a reflected XSS risk while the module is active.
- The source comment admits that users navigating during the outage are sent back to the village or shades; this is known and left as is.
