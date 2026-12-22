# Check Superuser Flags

`classic-lotgd/check_flags.php` · **Category:** Administrative · **Version:** 1.01 · **Author:** Chris Vorndran
**Requires:** None
**Source:** check_flags.zip from dragonprime-reborn.ca

## Summary
A small admin tool that lists every account holding a chosen superuser flag. Useful for auditing who has which staff permissions.

## Resurrection compatibility
**Not planned for conversion.** A small megauser tool that lists who holds a given staff flag. I'm not planning to convert it.

## What it does
- Megausers (SU_MEGAUSER) get a "Check SU Flags" link under Actions in the superuser grotto.
- The page shows a drop-down of 25 core superuser flags (Megauser, Edit Users, Manage Modules, Run Raw SQL, Never Expires, etc.).
- After choosing one, it lists all accounts with that bit set, ordered by account id, showing the name and the raw numeric `superuser` value. The viewing admin's own row is highlighted.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: adds the "Check SU Flags" nav for megausers.

## Database & files
Reads `accounts` (name, superuser). No tables of its own.

## Notes
- The run function does not call `check_su_access()`; it relies on the grotto link only being shown to megausers plus core forced navigation.
- The posted flag value is inserted into SQL unescaped (`superuser & {$flag[0]}`), so a user who can reach the form can inject SQL. Only megausers see the form, so the practical risk is low; casting to int would fix it.
- The flag label from the POST is echoed back through `output()` without escaping.
