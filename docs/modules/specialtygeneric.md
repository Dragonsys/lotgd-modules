# Specialty - Generic

`classic-lotgd/specialtygeneric.php` · **Category:** Theming · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (gemdust_wayback)

## Summary
Meant for servers that want no specialties: every character is silently given a "Standard" specialty with no fight skills. The code is incomplete and its install step changes existing specialties, so test it before use.

## Resurrection compatibility
**Not planned for conversion.** It is incomplete and reuses core specialty codes.

## What it does
- When a player would choose a specialty at the new day, the module sets their specialty to "Standard" and sends them straight back to the new day page, so no choice is shown.
- The comments at the top say to disable Cedrik's forgetfulness potion in the Inn, uninstall all other specialty modules and any events that add to a specialty (old man, forest fairy, foilwench), and use the translator to hide the specialty in bios.

## Settings
None.

## Player preferences
None.

## Hooks
- `choose-specialty` – sets "Standard" and redirects to `newday.php`.
- `specialtynames`, `specialtymodules` – intended to register the name and module (broken, see Notes).

## Database & files
On install: if `accounts` has `standard`/`standarduses` columns, copies them into prefs for a module named `specialtystandard` and drops the columns; then sets `specialty='DA'` for all accounts with `specialty='1'`. Uninstall sets `specialty=''` where it is `DA`.

## Notes
- `specialtynames` and `specialtymodules` use `$spec` and `$name`, which are never defined, so they register an empty key instead of "Standard".
- The install and uninstall code was copied from the Dark Arts specialty: it converts old specialty `1` to `DA` (Dark Arts) and, on uninstall, wipes the specialty of every Dark Arts player. That has nothing to do with "Standard".
- Redirecting inside `choose-specialty` means no other specialty module gets to output its choice.
