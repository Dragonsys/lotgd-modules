# NewdayRückblick (New Day Review)

`classic-lotgd/newdayreview.php` · **Category:** Character · **Version:** 0.1 · **Author:** Rohen von Falkenbruch
**Requires:** None
**Source:** lotgd-archivist/dragonprime_lotgd.de (2022-08-02/modules)

## Summary
Lets a player re-read the text of their last new day in a popup. German-language nav labels. Small and useful, but it depends on an `accounts_output.newdaytext` column that stock 1.1.x does not have.

## Resurrection compatibility
**Not planned for conversion.** It re-reads a `newdaytext` column that only the LotBD core writes; the game keeps no copy of the new-day text to show.

## What it does
- On the Preferences page footer, adds a "Mein Charakter" (My character) nav header with "Letzter Newday" (Last new day), which opens a popup.
- The popup "Mein letzter Newday" shows the stored HTML from `accounts_output.newdaytext` for the current player.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-prefs` – adds the popup nav.

## Database & files
Reads `accounts_output.newdaytext` (not part of stock 1.1.x; the stock table only has `output`). Something else, such as a modified newday.php, must fill that column.

## Notes
- The name in the file is in Latin-1 ("NewdayRückblick"), which shows as a broken character on a UTF-8 server.
- `override_forced_nav` is set, but the run function only reads the current session user's own row, so this exposes nothing.
- Without the `newdaytext` column the query fails and the popup is empty.
