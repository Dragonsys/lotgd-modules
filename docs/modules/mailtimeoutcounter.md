# Mailtimeoutcounter

`classic-lotgd/mailtimeoutcounter.php` · **Category:** Mail · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An unfinished experiment that shows a JavaScript countdown to the login timeout on the mail write page. As written, it only works for account id 7.

## Resurrection compatibility
**Not planned for conversion.** An unfinished JavaScript experiment that only works for account 7.

## What it does
- On the mail "write" page (`op=write`), and only for the account with acctid 7, it prints a script and a read-only box counting down to now + `LOGINTIMEOUT` seconds. When the time runs out, the box shows "TIMEOUT! Login or copy the text!".

## Settings
None.

## Player preferences
None.

## Hooks
- `mailfunctions`: outputs the countdown on the write page.

## Database & files
None.

## Notes
- Hard-coded to `acctid == 7`, so it does nothing for anyone else.
- `$text` and `$length` are undefined, and the output includes a nested `<body onload>` tag inside the page. This was a test, not a finished feature.
- The countdown uses the browser's local clock against a server-computed target, so it is off when time zones differ.
