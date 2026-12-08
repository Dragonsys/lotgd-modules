# Season Two Countdown

`improbable-island/modules/countdown.php` · **Category:** Improbable · **Version:** 2009-07-04 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A one-off maintenance switch Improbable Island used while taking the game down. In its current state it shows a "down for a couple of minutes" banner on every page and logs out every player except account 1. Do not activate it unless that is exactly what you want.

## What it does
- On every page header it prints a centred red notice that the game is down to fix a commentary bug, with instructions to close Global Banter and leave the current page.
- It sets `loggedin = 0` for every account whose `acctid` is not 1, so all other players are effectively kicked out while it is active.
- The original countdown (to Unix time 1246827600, July 2009, the Season Two changeover) is commented out; the helper `countdown_timeleft()` that formats days/hours/minutes/seconds is still present but unused.

## Settings
None.

## Player preferences
None.

## Hooks
- `everyheader`: prints the notice and logs out non-admin players.

## Database & files
None.

## Notes
- The admin exemption is hard-coded to `acctid` 1, not to superuser flags.
- `countdown_run()` is empty. Runs on stock core as is (nothing Island-specific).
