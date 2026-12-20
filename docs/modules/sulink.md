# Superuser Link

`classic-lotgd/sulink.php` · **Category:** Administrative · **Version:** 0.11 · **Author:** Chris Vorndran
**Requires:** None
**Source:** sulink.zip from dragonprime-reborn.ca

## Summary
Adds a "Superuser Grotto" link to the nav bar of most pages for staff, and clears a stuck forest special when entering the Grotto.

## Resurrection compatibility
**Not planned for conversion.** The game already shows staff links on every page.

## What it does
- On every page except village, news, superuser and shades, players with any superuser flag other than `SU_DOESNT_GIVE_GROTTO` get a "Superuser" section with "Superuser Grotto" (hotkey X).
- When the Grotto is opened, a non-empty `specialinc` is cleared, so a staff member caught in a special event is released.

## Settings
None.

## Player preferences
None.

## Hooks
- `everyfooter` – Grotto link.
- `superuser` – clears `specialinc`.

## Database & files
None.

## Notes
- `specialinc` is set to the number 0 rather than an empty string; core treats it as empty.
- `superuser & ~SU_DOESNT_GIVE_GROTTO` shows the link for any superuser flag other than that one, including minor flags.
