# Bio Alt

`classic-lotgd/bioalt.php` · **Category:** Administrative · **Version:** 1.2 · **Author:** Dan Norton
**Requires:** None

## Summary
Staff tool that adds "possible alts" lookups to character bios, matching other accounts by IP address or by unique (cookie) ID. Only shown to accounts given the `viewallowed` pref.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this one out. It adds possible-alt lookups by IP or cookie ID to bios, for accounts with the `viewallowed` pref.

## What it does
- On any bio page, users with `viewallowed` get an "Alt Detection" nav with "View Possible Alts by IP" and "View Possible Alts by ID".
- **By IP:** lists accounts whose last IP starts with the character's full last IP, then accounts that share the first three octets (excluding those already listed). Each table shows name, IP, unique ID, hits, last on, and the account's referrer.
- **By ID:** lists all accounts with the same unique ID.
- A link returns to the bio.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| viewallowed | Is this person allowed to view alts (set per account in the user editor) | 0 |

## Hooks
- `bioinfo` – adds the Alt Detection navs for allowed viewers.

## Database & files
None. Reads the `accounts` table.

## Notes
- Access is controlled only by the pref, not a superuser flag; the run function itself does no permission check (it relies on LotGD's allowed-nav system).
- Hardening: `char` (a URL parameter carried over from the offered bio link, so not player-editable) goes into SQL without escaping and into the nav URL without encoding. Only accounts with `viewallowed` reach these pages.
- IP prefix matching uses `LIKE 'a.b.c%'`, so `1.2.3` also matches `1.2.30.x` etc.
- The prefs section title is copy-pasted as "Bio Commentary Preferences".
- Runs one extra query per row to look up referrer names.
