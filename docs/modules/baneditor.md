# Ban Editor

`classic-lotgd/baneditor.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
A replacement ban manager for the superuser grotto: lists bans by how soon they expire, and adds, edits and deletes IP or unique-ID bans. Several parts are broken (see Notes).

## Resurrection compatibility
**Not planned for conversion.** The core already sets up, lists and removes bans.

## What it does
- **Grotto** (`SU_EDIT_USERS`): "Editors > Ban Editor"; any link to `baneditor.php` is blocked.
- **List Bans**: first deletes expired bans, then shows bans expiring within 2 weeks (navs for 1 week … 4 years, or Forever for all). Columns: banner, reason, IP/ID, affected accounts (matching IP prefix or unique id), and time to expiry.
- **Add a Ban**: IP filter or unique ID, banner name, reason and duration in days (0 = permanent). "Search for User" finds accounts by fuzzy name/login and pre-fills a ban, showing other accounts with the same ID or similar IPs. You cannot ban yourself.
- **Edit / Delete** a ban from the list.
- The page checks `SU_EDIT_USERS` with `check_su_access()`.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: Ban Editor nav, blocks `baneditor.php`.

## Database & files
Adds an auto-increment `banid` primary key column to the **core `bans` table** on install (not removed on uninstall). Reads `accounts` for affected users and searches.

## Notes
- The Add form posts to `baneditor.php`, not to the module, so new bans are not saved by this module unless such a core file exists.
- Edit is broken: it tests undefined `$ip`/`$id` instead of the POST values, so the IP and ID are never changed, and the edit form's IP field is named `new`, not `ip`.
- POSTed banner, IP and ID values go into SQL unescaped (admin-only).
- Navs are added before the superuser check runs (the check still stops non-admins).
