# Winter Snow on HP (timelocked)

`classic-lotgd/wintersnow_home.php` · **Category:** Holidays|Christmas · **Version:** 0.1 · **Author:** Oliver Brendel
**Requires:** datemanager 1.0
**Source:** NB-Core/modules (holidays)

## Summary
Decorates the login (home) page with falling snow during a date window, and with fireworks on the day after it ends (New Year's Day with the defaults). Purely cosmetic.

## Resurrection compatibility
**Not planned for conversion.** It only runs inside a holiday date window, and I'm not offering holiday modules on Resurrection Enhanced.

## What it does
- On the home page (`index` hook):
  - Between `start` and `end` (default 12-1 to 12-31): a full-screen snow animation (100 white snowflakes).
  - On the single day after `end`: a fireworks animation instead.
  - Outside these days: nothing.
- The animations are drawn on a fixed, click-through canvas on top of the page (`pointer-events: none`, z-index 9999), so the page stays usable. Script URLs carry the file's modification time to avoid stale caches.

## Settings
| Setting | Description | Default |
|---|---|---|
| start | Activation start date (mm-dd) | 12-1 |
| end | Activation end date (mm-dd) | 12-31 |

(The settings title reads "Winter Castle Settings", copied from another module.)

## Player preferences
None.

## Hooks
- `index`: outputs the overlay placeholder and scripts on the home page.

## Database & files
- No tables.
- `modules/wintersnow_home/assets/overlay-bootstrap.js` reads the options from the placeholder's `data-` attributes and starts the effect; `snow-overlay.js` and `fireworks-overlay.js` draw the snow and fireworks. All local, no external URLs.
- Uses `datemanager_normalize_window()` from `modules/datemanager.php`.

## Notes
- Snow count, colors, particle counts and timings are hard-coded in the PHP, not settings.
- Uses PHP 7.4+ syntax (typed closure parameters and return types).
