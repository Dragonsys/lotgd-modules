# RP last comment when/in

`classic-lotgd/rp_lastcomment.php` · **Category:** RP Modules · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** cities (checked at install only)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows, at the bottom of every village page, who last posted in each village's chat and how long ago. Helps roleplayers find active villages.

## Resurrection compatibility
**Not planned for conversion.** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it.

## What it does
- **Village footer** (not during a village event): lists "Name posted a comment in Village X ago" for each village, with the time broken into days/hours/minutes/seconds.
- The village list comes from the `validlocation` and `scrylocation` hooks plus the core village name (section `village`).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| talks | Current number of times user has spoken (not used by the code) | 0 |

## Hooks
- `footer-village` – builds and prints the list.

## Database & files
Reads `commentary` joined with `accounts`, one query per village on every village page load (no caching).

## Notes
- Install fails unless the `cities` module is installed.
- The sort callback returns only 1 or 0 (never -1), so the "most recent first" order is unreliable, especially on PHP 8.
- An unused `$new_out` variable sits next to the real `$newout`.
- A village with no comments shows an empty name and a time since the Unix epoch.
