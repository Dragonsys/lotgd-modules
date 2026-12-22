# Buy non-expiration account

`classic-lotgd/lodgenonexpiration.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Oliver B.
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Hunter's Lodge purchase that makes the player's account never expire, by setting the core "never expire" superuser flag. Also shows an "Eternal Ninja" label on the MoTD link.

## Resurrection compatibility
**Not planned for conversion.** I decided against converting the account-never-expires purchase.

## What it does
- **Lodge:** "Account Non-Expiration (N points)" under "Permanency!", or "(already bought)".
- **Buy:** if the player has `cost` unspent donation points (default 50), spends them, sets `bought`, and adds `SU_NEVER_EXPIRE` to the account's superuser flags (written directly with SQL).
- **New day:** re-applies the flag for buyers in case it was removed.
- **MoTD link:** buyers see an "Eternal Ninja" heading above it.
- **Points description:** explains the offer (mail and comments still expire).

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Cost in donation points | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Has the user bought this? | 0 |

## Hooks
- `lodge` – purchase link.
- `motd-link` – "Eternal Ninja" label.
- `pointsdesc` – lodge description.
- `newday` – re-applies the flag.

## Database & files
Updates `accounts.superuser` directly.

## Notes
- The SQL uses the table name `accounts` without `db_prefix()`, so it fails on servers with a table prefix.
- Buyers now have `superuser > 0`; code that treats any superuser value as staff (e.g. `inactivemods`) will list them.
- The confirm step never checks donation points or whether the perk was already bought; it leaves that to the navigation leading up to it.
