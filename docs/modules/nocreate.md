# No New Account Creation

`classic-lotgd/nocreate.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Catscradler
**Requires:** None
**Source:** sucreate.zip from dragonprime-reborn.ca

## Summary
Closes new account registration: hides the "Create a character" link on the login page and blocks the creation form for visitors who are not logged in.

## Resurrection compatibility
**Not planned for conversion.** The game already has a setting that closes new sign-ups.

## What it does
- Removes the `create.php` link from the index page.
- On create.php with no `op` or `op=create`, calls `do_forced_nav(false, false)`, which sends anyone not logged in away, so the form cannot be shown or submitted. Other create.php ops (password recovery, email validation) still work.

## Settings
None.

## Player preferences
None.

## Hooks
- `index`: blocks the create link.
- `header-create`: forces login for account creation.

## Database & files
None.

## Notes
- No setting to toggle; activate or deactivate the module to open or close registration.
