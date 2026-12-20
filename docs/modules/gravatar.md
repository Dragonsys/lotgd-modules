# Gravatar

`classic-lotgd/gravatar.php` · **Category:** General · **Version:** 1.0 · **Author:** CortalUX
**Requires:** None
**Source:** gravatar.zip from dragonprime-reborn.ca

## Summary
Shows each player's Gravatar (looked up by their registered email address) on their bio page. Depends on the old gravatar.com `avatar.php` URL format.

## Resurrection compatibility
**Not planned for conversion.** Loads each player's picture from gravatar.com, and Resurrection loads nothing from other sites.

## What it does
- On a player's bio page it outputs "Gravatar:" and an 80x80 image from `http://www.gravatar.com/avatar.php?rating=...&gravatar_id=<md5 of email>&default=<pathTo>&size=80`, with an optional coloured border.
- Images above the configured `rating` are replaced by gravatar.com with the default image.
- Whether it is shown depends on the **viewer's** `user_show` pref, not the bio owner's.
- Install: copy `modules/gravatar/images/gravatar/default.png` to `images/gravatar/default.png` in the game root (the default `pathTo` points there). A GIMP template is in `images/gravatar/templates/template.xcf`.

## Settings
| Setting | Description | Default |
|---|---|---|
| pathTo | URL of the default image | `<serverurl>images/gravatar/default.png` |
| rating | Highest Gravatar rating allowed (G, PG, R, X) | PG |
| border | Add a border to the image | No |
| borderCol | Border colour (hex) | #000000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_show | Show Gravatars (on bios you view) | Yes |

## Hooks
- `biostat` (priority 51): looks up the bio owner's email and outputs the image.

## Database & files
Reads `accounts.emailaddress`. Bundled files: `modules/gravatar/images/gravatar/default.png`, `templates/template.xcf`, `modules/gravatar/readme.txt`. External: `http://www.gravatar.com/avatar.php`.

## Notes
- `getmoduleinfo` has a side effect: it computes the server URL and calls `savesetting("serverurl", ...)` every time module info is read if the stored value lacks a trailing slash.
- The legacy `avatar.php` endpoint and plain http may no longer work; modern Gravatar uses `https://www.gravatar.com/avatar/<hash>`.
- Email addresses are hashed with MD5 but not lowercased/trimmed, so mixed-case emails will not match.
- The alt text escapes `"` as `\"`, which is not valid HTML escaping; names go through `full_sanitize` first, so impact is small.
- Embedding the image leaks the hashed email and the viewer's IP to gravatar.com.
