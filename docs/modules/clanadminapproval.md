# Clan Approval

`classic-lotgd/clanadminapproval.php` · **Category:** Clan · **Version:** 20070829b · **Author:** Sixf00t4
**Requires:** None
**Source:** Clans__clanadminapproval00.zip from dragonprime-reborn.ca

## Summary
Requires staff approval before a newly founded clan can use its clan hall. Members of an unapproved clan are redirected to a "pending approval" page; staff approve or deny clans from the grotto, and denied founders get their founding cost back.

## What it does
- **Clan hall**: whenever a member of a clan whose `appstatus` is not 1 opens a clan page, they are redirected to a page saying the clan is pending approval (with a link back to their village) and suggesting they recruit applicants meanwhile.
- **Grotto**: "Process clan applications (N)" lists pending clans with name, founder, number of applicants, and Approve/Deny links.
  - **Approve**: sets `appstatus` to 1 and mails the clan's leader.
  - **Deny**: refunds the clan founding cost to the leader (core `goldtostartclan`/`gemstostartclan`, default 10000 gold/15 gems, or the payintoguilds module's price where it applies), mails them, removes every member from the clan, deletes the clan and its clan objprefs.

## Settings
None.

## Player preferences
None.

Clan preferences (`prefs-clans`):

| Preference | Description | Default |
|---|---|---|
| appstatus | Is this clan approved | 0 |

## Hooks
- `footer-clan`: redirects members of unapproved clans to the wait page.
- `superuser`: application list link with count.

## Database & files
Reads `clans` and `accounts`; on deny updates `accounts`, deletes from `clans` and `module_objprefs`.

## Notes
- **Existing clans are locked out after installing**: every clan without `appstatus` = 1, including clans that existed before the module was installed, is treated as pending. Approve existing clans (or set their pref) right after installing.
- The grotto link is shown to every user who can enter the grotto, with no superuser flag check, and `run()` does not call `check_su_access()`; anyone with grotto access can approve or deny (and so delete) clans.
- The "new clan" message branch tests an undefined `$op` and never runs.
- The deny refund goes to the first member with rank above applicant, which may not be the founder.
