# Serverdisclaimer

`classic-lotgd/serverdisclaimer.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A static disclaimer page linked from the login page and the village. The text is Shinobi Legends' own, including the original server holder's name and postal address, so it must be rewritten before use anywhere else.

## Resurrection compatibility
**Not planned for conversion.** It uses another server's operator address.

## What it does
- Adds "Disclaimer of this Game" under "Info" on the login page and in the village. Viewable without logging in.
- The page says the site is a non-commercial Naruto fan server on the LotGD engine, that Naruto material belongs to its copyright holders, and that donations only cover server costs, followed by the technical admin's contact data.
- With `type=1` it renders as a popup.

## Settings
None.

## Player preferences
None.

## Hooks
- `index` – nav on the login page.
- `village` – nav in the village.

## Database & files
None.

## Notes
- The text and contact address are hard-coded in `serverdisclaimer_dis()`; edit them for your server.
- `villagenav()` is called without loading `lib/villagenav.php`.
- `allowanonymous` is set; the page takes no input.
