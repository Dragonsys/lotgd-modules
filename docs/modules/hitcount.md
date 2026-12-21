# Hit Counter

`classic-lotgd/hitcount.php` · **Category:** General · **Version:** 0.4 · **Author:** Chris Vorndran
**Requires:** None
**Source:** hitcount.zip from dragonprime-reborn.ca

## Summary
Shows a simple hit counter on the login (index) page and counts each view.

## Resurrection compatibility
**Not planned for conversion.** It only shows a hit counter on the login page.

## What it does
- Each view of the index page shows "Current Hit Count: N" and adds 1 to the stored count.
- Placement: above the login form near the statue (`hook` = 1) or below the display selector at the page footer (`hook` = 2, default).

## Settings
| Setting | Description | Default |
|---|---|---|
| count | Current hit count | 100 |
| hook | Where to show it: 1 Above Login, 2 Below Display Selector | 2 |

## Player preferences
None.

## Hooks
- `index`: shows and increments the count when `hook` = 1.
- `footer-home`: shows and increments the count when `hook` = 2.

## Database & files
None (count is a module setting).

## Notes
Every page view writes a module setting, which also invalidates the module settings cache; on a busy site this is extra database load. Reloads count as hits.
