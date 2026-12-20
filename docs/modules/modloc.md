# Module Locations

`classic-lotgd/modloc.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** CortalUX
**Requires:** None

## Summary
An admin tool that lists every installed module's "location" setting and which village it points to, and flags modules pointing at villages that no longer exist.

## Resurrection compatibility
**Not planned for conversion.** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it.

## What it does
Admins with the Manage Modules flag get "View Module Locations" in the grotto (Mechanics) and on the module manager page. The page shows a table of Module Name, the setting's question text, current location and a link to that module's settings. Navs let you show all, show only errors (locations not returned by any `validlocation` hook or the main village), or filter by one village. At the bottom it shows the total count, how many modules are hooked to each village, and the number of errors.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-modules` — adds the nav on the module manager page (SU_MANAGE_MODULES only).
- `superuser` — adds the nav in the grotto (SU_MANAGE_MODULES only).

## Database & files
None. Reads the `modules` table.

## Notes
- Uses `split()`, removed in PHP 7.
- With a village filter, the "No modules are hooked" message only appears when there are no location settings at all, not when none match the filter.
