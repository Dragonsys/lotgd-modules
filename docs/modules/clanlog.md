# Clan Log (Who Did What)

`classic-lotgd/clanlog.php` · **Category:** Clan · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Keeps a per-clan log of rank changes and removals, viewable by clan leaders, who can also add notes.

## What it does
- When the clan membership page (`clan.php?op=membership`) processes a rank change (`setrank` + `whoacctid`) or a removal (`remove`), a line such as "<player> changed rank of X to Officer" or "<player> removed X from the clan" is written into the clan's log.
- **Clan hall**: leaders see "View Clan Log", which shows the log as a commentary area (30 lines) where they can add notes.

## Settings
None.

## Player preferences
None.

## Hooks
- `clanhall` – "View Clan Log" nav for leaders.
- `footer-clan` – logs rank changes and removals on the membership page.

## Database & files
Commentary section `clanlog-<clanid>`, written with `injectrawcomment()`.

## Notes
- The source says it needs 1.1.1 or later (uses `commentdisplay()`, `injectrawcomment()` and the `clanranks` hook).
- The log entry is written whenever the request carries those parameters, without checking whether core actually allowed the change, so a refused change can still be logged.
- The run page does not check the viewer's rank or clan; it trusts the links that lead to it.
- In the removal branch the name is not passed through `addslashes()` (the rank-change branch is), so a name containing a quote would break the insert on cores that do not escape `injectrawcomment()`.
