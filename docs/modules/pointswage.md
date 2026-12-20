# Points Wage

`classic-lotgd/pointswage.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Red Yates
**Requires:** None

## Summary
Pays staff (or anyone) a regular wage in donator points every set number of game days.

## What it does
An admin sets a `wage` (points) and optional `reason` on a player's module prefs. A server-wide counter advances each game day; every `period` game days (default 28) every player with a non-zero wage gets that many points added to their donation total and a system mail "You have received N donation points for <reason>."

Only users with the Donation Editor flag (SU_EDIT_DONATIONS) can save this module's settings or anyone's prefs for it.

## Settings
| Setting | Description | Default |
|---|---|---|
| period | Game days between each payday | 28 |
| day | Day in period (counter) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| wage | Donation points wage | 0 |
| reason | Reason for wage | wages |

## Hooks
- `newday-runonce` — advances the counter and pays wages on payday.
- `validateprefs`, `validatesettings` — reject edits from users without SU_EDIT_DONATIONS.

## Database & files
None. Reads `module_userprefs`, updates `accounts.donation`.

## Notes
- Negative wages are paid too (they subtract points).
- The validation hooks fire for this module's own prefs/settings forms, so they only guard edits of this module.
