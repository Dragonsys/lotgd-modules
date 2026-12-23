# Spam blocker - list.php

`classic-lotgd/listspam_blocker.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
Rate-limits the public "List Warriors" page (`list.php`) for logged-out visitors by /24 subnet, to stop crawlers hammering an expensive page.

## Resurrection compatibility
**Not planned for conversion.** The player list is cheap for the game to serve, so there is little to protect, and flooding is better stopped at Cloudflare for every page at once. The original's counters also never reset, so a subnet that passes 20 hits stays blocked for good. I removed the converted copy.

## What it does
- Each hit on `list.php` is counted against the visitor's class-C subnet (first three octets of the IP). Hits whose `c` parameter starts with `1-` (likely no session) count 5.
- Once a subnet exceeds 20 counted hits, logged-out visitors from it get a "Too many accesses... try again tomorrow" page instead. Logged-in players are never blocked.
- About 1 in 50 hits runs a cleanup meant to drop subnets older than a day.

## Settings
None declared. Uses an undeclared module setting `lists` (serialized array of subnet → addtime, accesses).

## Player preferences
None.

## Hooks
- `header-list` — counts the hit and blocks if over the limit.

## Database & files
None (state kept in the `lists` module setting, rewritten on every list.php hit).

## Notes
- Bug: cleanup uses `date("-1 day")`, which formats the current date rather than computing a timestamp, so entries are never expired correctly. Counters effectively never reset, so a subnet that passes 20 hits stays blocked for logged-out users permanently (until the setting is cleared).
- Writes the whole serialized list on every page hit; the setting grows without bound.
- Calls `debug($lists)` on every hit, dumping all tracked subnets to users who can see debug output.
- Reads `$_GET['c']` without checking it exists.
