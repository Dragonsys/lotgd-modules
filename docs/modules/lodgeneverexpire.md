# Lodge - Account Never Expires

`classic-lotgd/lodgeneverexpire.php` · **Category:** Lodge · **Version:** 1.0.2 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** lodgeneverexpire_v1.0.2.zip from dragonprime-reborn.ca

## Summary
Lets players buy a "never expire" flag with Lodge (donation) points, and awards it automatically to big spenders and veteran dragon slayers. A flagged character is protected from deletion.

## Resurrection compatibility
**Not planned for conversion.** I chose not to convert this Lodge perk.

## What it does
- **Buying:** in the Hunter's Lodge a "Use Points" nav "Character Never Expires (N points)" appears for players who do not have the flag (and do not already have the core `SU_NEVER_EXPIRE` superuser flag). Confirming costs `cost` points (default 2000) if the player has that many unspent points.
- **Spending award:** whenever a player without the flag views the Lodge and their total points spent (`donationspent`) reaches `award` (default 20000), they get the flag and a thank-you system mail.
- **Dragon-kill award:** on a dragon kill, a player with at least `reachdk` dragon kills (default 300) gets the flag and a congratulations mail.
- Each flag is stored as the date/time it was granted. Setting any of the three thresholds to 0 disables that path.
- **Protection:** on the `delete_character` hook, if any of the three prefs is set the module sets `dodel` to false, so the core cleanup refuses to delete the character.
- **Admin view:** superusers with `SU_EDIT_USERS` get "Never Expire Players" under Mechanics in the Grotto, listing players in three tables (bought, awarded with points spent, DK reward with kill count), with mail and bio links.
- Adds a line to the Lodge points description and to the `lodge_incentives` list.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Points cost of the never-expire flag (0 disables buying) | 2000 |
| award | Award the flag when the player has spent this many points (0 disables) | 20000 |
| reachdk | Award the flag at this many dragon kills (0 disables) | 300 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Date/time the flag was bought | (empty) |
| awarded | Date/time the flag was awarded for spending | (empty) |
| dkreward | Date/time the flag was awarded for dragon kills | (empty) |

## Hooks
- `delete_character` (priority 10) – blocks deletion of flagged characters.
- `footer-lodge` – checks the spending award and adds the buy nav.
- `pointsdesc` – describes the purchase on the points page.
- `lodge_incentives` – adds the purchase to the incentives list at its cost.
- `dragonkill` – checks the dragon-kill award.
- `superuser` – adds the "Never Expire Players" list for user editors.

## Database & files
Uses `accounts` and `module_userprefs` (read-only joins for the admin list). No tables of its own.

## Notes
- Blocking `delete_character` stops every deletion that goes through the core cleanup, not only automatic expiry, so admins deleting a flagged character will also be refused until the prefs are cleared.
- Bug: on purchase, `array_push()` returns a count, so `donationconfig` is overwritten with an integer instead of the updated array, wiping the player's existing donation config entries.
- `$point[0]` (typo for `$points[0]`) is used when `cost` is 1, so the word "point" is blank in that case.
- The `seeplayers` page has no `SU_EDIT_USERS` check of its own and depends on the Grotto nav. `$i` is never incremented, so table rows are not striped.
