# Show Last Regs for Grotto

`classic-lotgd/showlastregistered.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A grotto page listing the 30 most recently registered accounts with their last IP and unique ID, to help moderators spot multi-accounts and spam sign-ups.

## Resurrection compatibility
**Not planned for conversion.** The game's account list already shows each account's last IP and browser ID.

## What it does
- **Grotto**: staff with comment-editing or petition-editing rights get "Show Last Registered Players" under Mechanics.
- The page shows a table of the 30 newest accounts: name, registration date, last IP and last unique ID (cookie). Megausers also get an "Edit" link to the user editor for each row. A "Refresh" nav reloads it.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – grotto nav for SU_EDIT_COMMENTS or SU_EDIT_PETITIONS.

## Database & files
Reads `accounts`.

## Notes
- Shows IPs and unique IDs to moderators who may not otherwise have user-editor access; decide whether that suits your staff policy.
- The run page does not check superuser flags again; it counts on the link being offered only to staff.
- `superusernav()` is called before `page_header()`; it still works but is out of the usual order.
