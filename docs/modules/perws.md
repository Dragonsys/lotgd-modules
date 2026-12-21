# Bio: Personal Website

`classic-lotgd/perws.php` · **Category:** General · **Version:** 1.01 · **Author:** Chris Vorndran
**Requires:** None
**Source:** perws.zip from dragonprime-reborn.ca

## Summary
Players can enter a personal website name and URL in their preferences, which is shown as a link in their bio; staff can ban individual URLs. The URL and name are output without escaping, so it allows stored script injection.

## Resurrection compatibility
**Not planned for conversion.** Its bio link is output without escaping, which allows stored script injection.

## What it does
- **Preferences**: "What is the name of your website?" and "What is the URL?" (the `user_` prefs are player-editable).
- **Bio**: "Personal Website: <name>" linking to the URL in a new window, unless the URL is banned.
- **Grotto** "Moderate URLs" (players with the `access` pref): lists all users with a website, with Ban / Un-Ban links. Banning mails the user a fixed notice.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_name | Website name (player-editable) | (empty) |
| user_link | Website URL (player-editable) | (empty) |
| ban | URL banned | 0 |
| access | Can use the moderation page | 0 |

## Hooks
- `superuser`: moderation nav.
- `biostat`: website link.

## Database & files
No tables; the moderation list joins `module_userprefs` three times.

## Notes
- **Security - XSS:** the bio output passes `user_link` and `user_name` through `output(..., true)` (HTML allowed), and the moderation list uses `rawoutput` on both. A player can enter a URL such as `javascript:...` or one that breaks out of the `href='...'` attribute, injecting script into every bio view and into the moderators' list page.
- The moderation page has no access check of its own (relies on the Grotto nav). `$sesion` typo; the closing `</table` tag is missing `>`.
