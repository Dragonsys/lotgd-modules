# User Rename

`classic-lotgd/namechange.php` · **Category:** Lodge · **Version:** beta · **Author:** Haku/Chicu, thanks to XChrisX and Nightborn
**Requires:** None
**Source:** namechange.zip from dragonprime-reborn.ca

## Summary
A German-language Lodge option meant to let players change their character name (and login) for donation points. As written it does not work: the confirmation step always rejects the input.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the name change option.

## What it does
- Adds "Namen ändern (N Punkte)" to the Lodge, N = `cost`.
- Players with at least 1000 total donation points (hard-coded, not `cost`, and not points still available) get a form with a colored-name field (if `allowcolor`) and a plain-name field.
- Intended flow: confirm the new name, check the login is unused, then set the name (with title), set the login to the plain name, charge `cost` points and post a news item.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Donation points per rename | 1000 |
| allowcolor | Allow colors in the new name | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tempnname | Name awaiting confirmation (hidden) | null |
| nocolorname | Name awaiting confirmation without colors (hidden) | null |
| oldname | Old name (hidden) | null |

## Hooks
- `lodge`: nav link.
- `pointsdesc`: description line (does not use the `format`/`count` arguments).

## Database & files
None.

## Notes
- **Broken**: `setname1` uses `$eingabe==httppost(...)` (comparison, not assignment), so `$eingabe` is always empty, equals its sanitized form, and the player always gets "only without colors". `setname2` has the same mistake with `$tempnname`.
- If the typos were fixed it would still be unsafe: the login is set from the POSTed plain name without validation, the duplicate check would use an unescaped value in SQL, the colored name is not checked to match the plain one, and the news line is built from raw player input. Do not enable without a rewrite.
- `page_header()` has no title.
