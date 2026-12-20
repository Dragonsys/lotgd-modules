# Admin Utilities

`classic-lotgd/adminutils.php` · **Category:** Administrative · **Version:** 0.02 BETA · **Author:** Lisstrielle
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
A beta admin toolkit: grotto links for adding news items and emptying "trash" petitions, plus an automatic spam-petition purge. Its page files are missing from the archive, so only the automatic purge works.

## Resurrection compatibility
**Not planned for conversion.** A beta grab-bag where each piece belongs somewhere else.

## What it does
- **Grotto** (megausers): "Admin Utilities" section with "Add Daily News Item", "Empty Trash" and, if the `larpchar` module is active, "LARP Utilities".
- **News page** (megausers): "Add Daily News Item" under "Superuser".
- **Automatic purge:** when any superuser gets a new day and `removetrash` is on, every petition whose body contains `trashword1`–`3`, or whose status is 8, is deleted. The count is added to `trashcount` and shown to that superuser.
- The settings note says status-8 ("trash") petitions need a core change.

## Settings
| Setting | Description | Default |
|---|---|---|
| trashword1 | Auto-remove petitions whose body contains this | viagra |
| trashword2 | Auto-remove word 2 | cialis |
| trashword3 | Auto-remove word 3 | levitra |
| trashcount | Petitions removed so far | 0 |
| removetrash | Remove trash on new day | Yes |

## Player preferences
None.

## Hooks
- `superuser`: grotto links.
- `newday`: petition purge (superusers only).
- `footer-news`: news link.

## Database & files
Deletes from `petitions`. The run page includes `modules/adminutils/addnews.php` and `modules/adminutils/removetrash.php`, which were not in the module's own archive; they ship separately in the "Adminutils Files" download and have been placed in `modules/adminutils/`.

## Notes
- If all three trash words are emptied, the purge SQL becomes `WHERE  OR (status='8')`, which is a syntax error.
- The trash words are inserted into SQL without escaping and passed through `translate_inline`. Admin-only input.
- Deleting is permanent and happens silently on a superuser's new day. Matching is a plain substring match, so real petitions that mention a trash word are also removed.
