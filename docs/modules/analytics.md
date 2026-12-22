# Analytics

`classic-lotgd/analytics.php` · **Category:** Administrative · **Version:** 2008-07-28 · **Author:** Dan Hall, and anyone who wants to join in
**Requires:** None
**Source:** analytics.zip from dragonprime-reborn.ca

## Summary
A simple player-retention report for admins: for each registration date, how many characters were created, how many still exist, and how much they donated. It only knows about deleted characters from the time it was installed.

## Resurrection compatibility
**Not planned for conversion.** It reports retention for admins, but it only knows about deleted characters from the time it was installed, so I'm leaving it out.

## What it does
- Adds an **Analytics** nav to the superuser grotto (for anyone who can open the grotto).
- The report lists, newest date first: characters created that day, characters still active, retention rate (%), and total donation points of both. Small bar images (`images/trans.gif`) show the counts.
- When a character is deleted, its account id, deletion date, registration date and donation points are copied to the `expchars` table so the report can count it.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: Analytics nav.
- `delete_character`: records the deleted character in `expchars`.

## Database & files
Creates table `expchars` (acctid primary key, dateexpired, datecreated, donation). Not dropped on uninstall. Reads `accounts`.

## Notes
- `analytics_run()` does no superuser check; it relies on the grotto nav.
- The "download" field is literally "fix this".
- Each registration day without deleted characters (or without live ones) causes undefined-index notices; the page also adds navs before `page_header()`.
- A character deleted twice (or an acctid reused) would fail the primary key insert silently.
