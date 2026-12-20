# Rules of this Server

`classic-lotgd/rulesofthisgame.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A static "Rules of this Game" page linked from the login page and the village. The rules text is Shinobi Legends' own and hard-coded, so you must edit the PHP to use it on another server.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): its rules text is that server's own and hard-coded. `siterules` gives a rules page whose text is set in its settings.

## What it does
- Adds "Rules of this Game" under "Info" on the login page and in the village. The page is viewable without logging in.
- The page lists ten rules (no pornographic content, discrimination, rude language or racism; be nice; multi-accounts allowed but not to benefit each other or move donation points; no advertising other LotGD games; report bugs; use normal language; the email holder owns the account; shared-computer bans), signed "Neji".
- With `type=1` it renders as a popup instead of a full page.
- On the character creation form, adds a warning about insecure passwords.

## Settings
None.

## Player preferences
None.

## Hooks
- `index` – nav on the login page.
- `village` – nav in the village.
- `create-form` – password warning.

## Database & files
None.

## Notes
- `allowanonymous` is set so logged-out visitors can read it; the page has no inputs.
- `villagenav()` is called without loading `lib/villagenav.php`.
- Rule 3 says multi-accounts are allowed and the text refers to Naruto; rewrite it for your server.
