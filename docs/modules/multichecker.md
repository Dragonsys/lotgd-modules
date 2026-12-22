# Multichecker

`classic-lotgd/multichecker.php` · **Category:** Multichecker · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** multichecker0.zip from dragonprime-reborn.ca

## Summary
An admin tool for finding multi-accounts and self-referrals by shared IP address or cookie ID, with one-click "derefer" and a whitelist. It has no access check on its pages and exposes every player's IP and email address; do not install as is.

## Resurrection compatibility
**Not planned for conversion.** Its pages have no access check, so any logged-in player can read every account's IP address and email. It is left out.

## What it does
- Megausers get "Multichecker" under "Mechanics" in the grotto.
- Four reports, each a table of account pairs (login, acctid, referrer, IP or cookie ID, both email addresses):
  - **Check by IP** – accounts sharing `lastip`.
  - **Check by Cookie ID** – accounts sharing `uniqueid`.
  - **Self-referral by IP / by ID** – the same, limited to pairs where one account referred the other (shows the referred account's level).
- Self-referral rows (in red) get **Derefer** (sends the referrer a system mail signed with the admin's name and sets the multi's `referer` to 0) and **Add to Whitelist** (excludes that account from later reports). "This search without whitelisted players" reruns a report ignoring the whitelist.

## Settings
| Setting | Description | Default |
|---|---|---|
| whitelist | Stored whitelist of account ids (serialized, view only) | (blank) |

## Player preferences
None.

## Hooks
- `superuser` – grotto link for megausers.

## Database & files
Self-joins on the `accounts` table; updates `accounts.referer`; sends system mail.

## Notes
- **Security (critical):** the module sets `override_forced_nav` and `multichecker_run()` never checks superuser flags. Any logged-in player can open `runmodule.php?module=multichecker&op=IP` (or `ID`) and read every account's login, IP or cookie ID and email address.
- **SQL injection:** `op=derefer` puts the `acctid` and `multi` query values straight into `SELECT ... WHERE acctid IN ($acctid,$victim)` and `UPDATE accounts SET referer=0 WHERE acctid=$victim`; because forced navigation is off, any player can supply them. `op=addtowhitelist` stores arbitrary values that are later inserted unquoted into `NOT IN (...)` in every report (stored injection). Derefer also lets any player send an official-looking system mail to any account.
- The file opens with the short tag `<?`; on servers with `short_open_tag` off the module will not load and its source is printed instead.
- `$previousaction` is used before it is assigned; the derefer/whitelist `addnav` URLs do not match the printed links (irrelevant only because forced navigation is overridden).
- The IP report joins every account against every other on `lastip`, which can be slow on large servers.
