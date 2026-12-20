# SU-Priv Module

`classic-lotgd/supriv.php` · **Category:** Administrative · **Version:** 1.2 · **Author:** Arune - Kevin Hatfield, bug fixes by Dragon89
**Requires:** None (works with the bladder, odor and usechow modules)
**Source:** supriv.zip from dragonprime-reborn.ca

## Summary
Meant to spare superusers from the hunger, bladder and odor needs added by other modules, by resetting them each new day.

## Resurrection compatibility
**Not planned for conversion.** It resets hunger and hygiene for staff.

## What it does
- On every new day it sets the `bladder` pref of the bladder module and the `odor` pref of the odor module to 0.
- For users whose `noincrement` pref is on (set by an admin in the User Editor), a low-priority (75) new-day handler also sets usechow's `chow` to 12367 and `hunger` to 0, running after bladder, odor and usechow.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| noincrement | Reset hunger/bladder/odor every new day for this user? | 0 |

## Hooks
- `newday` – resets bladder and odor.
- `newday` (priority 75, `supriv_newday_low_priority`) – resets chow/hunger if `noincrement`.

## Database & files
None. Writes prefs of the bladder, odor and usechow modules.

## Notes
- The bladder/odor reset is not limited to `noincrement` users or superusers: it runs for **every player** on every new day, which effectively disables those two modules' daily build-up for everyone.
- `chow` is set to the magic value 12367, which is specific to usechow's encoding.
