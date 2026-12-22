# GM Log (ban-based)

`classic-lotgd/gmlog.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Keeps a permanent per-account log of bans, so staff can see a character's ban history from its bio even after the ban itself has expired.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this one out. All it does is keep a ban history that staff can open from a bio page.

## What it does
- When a ban is saved on the bans page (`op=saveban`), it records the GM's login, date, IP or ID filter, expiry and reason once for every account that currently matches the banned IP (`lastip`) or unique ID.
- Staff with SU_EDIT_COMMENTS see "See GM Log" on bio pages; it lists that account's entries (date, reason, GM), newest first, with a note that the bans may have been caused by someone else using the account.

## Settings
None.

## Player preferences
None.

## Hooks
- `header-bans` (priority 50): records the ban.
- `biotop`: "See GM Log" link for staff.

## Database & files
Creates table `gm_log` (id, gm_name, ipfilter, uniqueid, reason, date, expiration, acctid).

## Notes
- The ban POST fields (`ip`, `id`, `reason`) go into SQL unescaped inside double quotes. Only staff with ban rights can post them, but a quote in the reason breaks the insert.
- The reason is shown on the log page without HTML escaping.
- `ipfilter` is `varchar(15)`, too short for IPv6.
- The run page uses the `userid` from the URL unquoted in SQL; it is staff-only, and it counts on the navigation links to keep everyone else out.
