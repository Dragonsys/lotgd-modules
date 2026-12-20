# Homepagenotifier

`classic-lotgd/homepagenotifier.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** homepagenotifier0.zip from dragonprime-reborn.ca

## Summary
Adds an admin-written announcement and optional "top player" lines to the login (index) page.

## What it does
- On the home page (hook priority 100), if `showstats` is on, shows three lines: the player with the most dragon kills, the most gold (hand + bank) and the most gems on hand. Locked accounts and superusers hidden from the leaderboard are excluded. Each query is cached.
- Then prints `hometext` if set; colour codes and HTML are allowed.

## Settings
| Setting | Description | Default |
|---|---|---|
| hometext | Text shown on the home page (use `n for line breaks; colours and HTML allowed) | empty |
| showstats | Show most-DK / richest / most-gems players | 1 |

## Player preferences
None.

## Hooks
- `index` (priority 100) – stats and text.

## Database & files
Reads `accounts` (cached as `homepage_notifier_stats_dk`, `_gold`, `_gems`).

## Notes
- The file starts with the short open tag `<?`, which fails on servers with `short_open_tag` off (the code is then printed instead of run).
- Sets `override_forced_nav` although it has no run function; harmless.
- The cached stats are never invalidated by the module, so they only refresh when the data cache expires.
