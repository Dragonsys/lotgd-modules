# Superuser Login

`classic-lotgd/sulogin.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Catscradler
**Requires:** None
**Source:** sulogin.zip from dragonprime-reborn.ca

## Summary
Provides a separate login page at `index.php?op=backdoor` so staff can log in when the home page hides the login form because the server is full.

## Resurrection compatibility
**Not planned for conversion.** An older version of `visalogin`, the same staff login page with a visa preference and a hook added.

## What it does
- Visiting `index.php?op=backdoor` redirects to the module's page, which shows a copy of the standard login form plus a hidden field `sulogin`.
- On login with that field set, players without `SU_EDIT_COMMENTS` or `SU_EDIT_USERS` get an error message and are sent back to the home page.
- Does not override the serversuspend module.

## Settings
None.

## Player preferences
None.

## Hooks
- `header-home` – redirects `op=backdoor` to the module page.
- `check-login` – rejects non-staff using the backdoor form.

## Database & files
None. Uses core `lib/md5.js` and the template's `login` block.

## Notes
- Sets `allowanonymous` so the page is reachable while logged out. The page only shows a login form; credentials still go through core `login.php`.
- Whether the "server full" limit is bypassed depends on core: the limit hides the form on the home page, so a direct login form works for anyone, but non-staff are bounced by the hook.
