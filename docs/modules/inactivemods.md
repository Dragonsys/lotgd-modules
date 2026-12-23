# Inactive Moderators

`classic-lotgd/inactivemods.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A superuser grotto page listing staff accounts that have not logged in for a set number of days.

## Resurrection compatibility
**Not planned for conversion.** A grotto page that lists staff who have not logged in for a while. I'm not planning a conversion.

## What it does
- Megausers get "Show inactive superusers" under "Mechanics" in the grotto.
- Lists accounts with any superuser flag whose last login is older than `expiration` days: account id, name, last on, days gone, DKs and the `stafflist` module's position text.
- A second view lists only accounts with the "never expire" flag (otherwise those are excluded).

## Settings
| Setting | Description | Default |
|---|---|---|
| expiration | Days without login to count as inactive | 10 |

## Player preferences
None.

## Hooks
- `superuser` – adds the link for megausers.

## Database & files
Reads `accounts`; reads `desc` pref of `stafflist` if present.

## Notes
- `run()` has no superuser check; it relies on the nav link only being shown to megausers.
- Accounts whose only flag is "never expire" (e.g. bought through `lodgenonexpiration`) count as superusers here and appear in the "never expire" view.
