# Grössere Bio

`classic-lotgd/bigbio.php` · **Category:** Bio · **Version:** 0.3.5 · **Author:** Basilius "Wasili" Sauter
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (anpera)

## Summary
A German-language "extended biography": players can write a long bio (default up to 2048 characters) shown on a separate page linked from their normal bio. Meant to be reviewed by staff, but the review editor was never written.

## Resurrection compatibility
**Not planned for conversion.** A German-language long bio page whose staff review editor was never written.

## What it does
- **Bio page:** adds "Ausführliche Biographie" (detailed biography) under "Sonstiges" on every player's bio. It shows the stored text; if staff marked it `bad` only a "not suitable" notice is shown; if `none` (unchecked) a warning that it has not been reviewed is shown above it. With `blockoldbio` on, the normal bio text is hidden.
- **Preferences page:** adds a link to edit your own extended bio. The edit page shows status, last check, any reward (donation points) and character count, plus a textarea.
- On save the text is cleaned: HTML stripped (or, with `allowhtml`, limited to `allowedTags` with blacklisted attributes renamed), LotGD format codes removed if `allowother` is off, colours removed if `allowcolor` is off, then cut to `biosize` characters.
- **Superuser grotto:** users with SU_EDIT_USERS get "Spielerbiographien" (player biographies), but the editor is empty (see Notes).
- All text is German.

## Settings
| Setting | Description | Default |
|---|---|---|
| biosize | Maximum characters | 2048 |
| allowcolor | Allow colour codes | 1 |
| allowother | Allow other codes like c, i, b | 1 |
| allowhtml | Allow basic HTML | 0 |
| blockoldbio | Hide the normal biography | 0 |
| allowedTags | Allowed HTML tags | `<br><b><h1>…<span><center>` |
| stripAttrib | Forbidden attributes, `;`-separated | javascript;onclick;…;style |

## Player preferences
None.

## Hooks
- `biotop` – link to the extended bio, optionally blanks the normal bio.
- `superuser` – editor link for SU_EDIT_USERS.
- `header-prefs` – edit link on the preferences page.

## Database & files
- Creates table `accounts_bigbio` (acctid, bio, checked none/good/bad, lastcheck, rewarded, lastreward); dropped on uninstall.

## Notes
- The admin editor (`op=editor`) is an empty switch, so there is no way to mark bios good/bad or reward them from the game; the superuser link leads to an empty page with no navigation.
- Saving a bio is meant to reset the review status to "none" (the form says so), but the code writes `rewarded = "none"` instead of `checked`, so a bio approved as `good` keeps that status after being rewritten.
- With `allowhtml` on, `removeEvilTags()` uses `preg_replace` with the `/e` modifier, which was removed in PHP 7 (fatal); the attribute blacklist would also be easy to bypass. Keep `allowhtml` off. The bio is output as raw HTML.
- Requesting the file with `?showdownloadorsourcecode` prints the module's own source code.
- Uses `villagenav()` without including `lib/villagenav.php`.
