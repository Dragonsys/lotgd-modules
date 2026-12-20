# Google Analytics

`classic-lotgd/google_analytics.php` · **Category:** Statistics · **Version:** 1.1 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds the old Google Analytics `ga.js` tracking code to every page. The tracking ID is hard-coded to Shinobi Legends' account, and `ga.js` is no longer supported by Google, so the module does nothing useful today.

## Resurrection compatibility
**Not planned for conversion.** It uses another site's ID and a retired script.

## What it does
- On every hit and on the index page, outputs a script that loads `google-analytics.com/ga.js` and records a page view for tracker `UA-4795356-1`.

## Settings
None (the tracker ID is in the code).

## Player preferences
None.

## Hooks
- `everyhit`: outputs the tracking script.
- `index`: outputs it again on the login page.

## Database & files
External script: `http://www.google-analytics.com/ga.js` or `https://ssl.google-analytics.com/ga.js`.

## Notes
- The ID `UA-4795356-1` belongs to Shinobi Legends; you would need to edit the code to use your own.
- Google retired Universal Analytics/`ga.js`; a current GA4 snippet would be needed instead.
- On the index page the script is output twice (both hooks fire).
- Sends visitor data to Google with no consent prompt, which may matter under privacy law.
