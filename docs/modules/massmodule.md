# Mass Module Things

`classic-lotgd/massmodule.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** Chris Vorndran
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (misc_wayback)

## Summary
A megauser tool in the Grotto to activate, deactivate or force-reinstall all modules at once, or all modules in one category.

## What it does
- **Grotto** (megausers only): "Mass Module Options" under Mechanics.
- **Activate All Modules**: asks for confirmation, then sets every module active except `serversuspend`.
- **De-Activate All Modules**: asks for confirmation, then deactivates every module except `massmodule` itself.
- **Reinstall All Modules**: asks for confirmation, then sets every module's `filemoddate` to `0000-00-00 00:00:00`, so core reinstalls each module the next time it loads. The text claims no information is lost.
- **Category Options**: lists categories with module counts. Picking one offers Activate, De-Activate or Reinstall for that category, which runs immediately with no further confirmation.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: adds the nav for SU_MEGAUSER.

## Database & files
Updates the core `modules` table directly.

## Notes
- `run()` does not re-check SU_MEGAUSER; it relies on the Grotto nav being the only way in.
- The category name (`op2`) is put into SQL without escaping (`category='$op2'`). It only comes from offered navs, but a category name containing an apostrophe would break the query.
- Writing `0000-00-00 00:00:00` fails on MySQL in strict mode (NO_ZERO_DATE), so reinstall may silently do nothing there.
- Activating everything also activates modules that were deliberately left off, and the category actions run on the first click.
- Counting categories uses `$seencats[$cat]++` on an unset key, which gives notices only.
