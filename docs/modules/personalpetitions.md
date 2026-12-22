# Personal Petition Categories

`classic-lotgd/personalpetitions.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** personalpetitions.zip from dragonprime-reborn.ca

## Summary
Lets admins add their own petition status categories (for example per staff member) to the petition viewer.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Custom petition statuses cannot work here: the core's status list is fixed, it never fires `petition-status`, and it refuses unknown statuses. The module's only hook is `petition-status`, which no core `modulehook()` calls. The statuses are a constant list in `lib/petition_status.php:9-18`, used by `viewpetition.php:31`, and a posted status outside it is refused with "Invalid petition status." (`viewpetition.php:44-46`). These paths are in the Resurrection v1.1.0 source.

## What it does
- When `categories` is set, the petition status list becomes: Top Level, Escalated, Unhandled, then the custom categories (status numbers 50, 51, ...), then In-Progress, Bug, Awaiting Points, Informational, Closed.
- Staff can then move petitions into these categories in the core petition viewer.
- The settings note warns: never remove a category while petitions use it or later ones, because the numbering shifts; rename unused ones instead.

## Settings
| Setting | Description | Default |
|---|---|---|
| categories | Comma-separated category names | (empty) |

## Player preferences
None.

## Hooks
- `petition-status` (priority 50): returns the extended status list.

## Database & files
None.

## Notes
- The hook returns its own fixed list and ignores the incoming one, so statuses added by other modules (or a changed core list) are dropped.
- Category names are not trimmed, so "a, b" gives " b" with a leading space.
