# View Last Page Hit

`classic-lotgd/su_viewlastpage.php` · **Category:** Administrative · **Version:** 0.0.1 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** su_viewlastpage_v0.0.1.zip from dragonprime-reborn.ca

## Summary
Replaces the User Editor's "last page hit" link with one that opens the player's last rendered page in a new window, with iframes and focus scripts disabled. Has no permission check; see Notes.

## Resurrection compatibility
**Not planned for conversion.** The user editor already has a last-page view.

## What it does
- On the User Editor (any op except search), hides the core `user.php?op=lasthit` nav and adds "View last page hit" under Operations, opening in a new window.
- The module page prints the stored HTML of the player's last page from `accounts_output`, with `<iframe src=` neutralised and `.focus();` replaced by `.blur();`.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-user` – swaps the nav on the User Editor.

## Database & files
Reads `accounts_output`.

## Notes
- **Security:** `su_viewlastpage_run()` does not check superuser flags, and the module sets `override_forced_nav`, so any logged-in player can request `runmodule.php?module=su_viewlastpage&userid=N` and read any other player's last page (mail, inventory, etc.).
- **SQL injection:** `userid` from the query string is put into the query inside quotes without escaping.
- Add a `SU_EDIT_USERS` check and `(int)` cast before using this module.
