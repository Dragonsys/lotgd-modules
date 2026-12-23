# Staff MotD/To-Do List

`classic-lotgd/gmotd.php` · **Category:** Administrative · **Version:** 0.21 · **Author:** Chris Vorndran
**Requires:** None
**Source:** gmotd0.zip from dragonprime-reborn.ca

## Summary
A message of the day for staff, shown from the Superuser Grotto, with a "NEW" marker until each staff member has read it.

## Resurrection compatibility
**Not planned for conversion.** A message of the day shown only to staff in the grotto. I'm not planning to convert it.

## What it does
- In the Grotto nav ("*Check Often*") a **Staff MotD** link appears, marked "- NEW" until the viewer has opened the current message.
- The page shows the message (newlines kept), who wrote it and when.
- Staff with `SU_EDIT_CONFIG` get **Setup MotD**: a textarea to write a new message and a choice of **Minor** edit (author and NEW flags unchanged) or **Major** edit (author set to the editor and everyone's "seen" flag reset).

## Settings
| Setting | Description | Default |
|---|---|---|
| gmotd | Message to be displayed in the Grotto | Standard MotD |
| id | Account id of the user that wrote it | 1 |
| date | Date the last MotD was written | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seen | Has the user seen the Grotto MotD | No |

## Hooks
- `header-superuser`: adds the MotD link in the Grotto.

## Database & files
Updates `module_userprefs` directly to reset `seen` on a major edit.

## Notes
- The setup page itself doesn't check `SU_EDIT_CONFIG`; it counts on the link only being shown to those staff.
- The `id` setting is inserted unquoted into SQL (admin-controlled value).
