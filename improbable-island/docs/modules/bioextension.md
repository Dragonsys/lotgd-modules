# Bio Extension

`improbable-island/modules/bioextension.php` · **Category:** Bio · **Version:** 2009-11-10 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A donator perk: players with enough donation points can write a long extended biography (with colour codes) and a link to their own web page, both shown on their bio.

## What it does
- In Preferences, players get an "Extended Biography" textarea and an external link field.
- On a bio page, if the owner's `donation` total is at least `threshhold` (default 500), the extended bio is shown (line breaks converted, slashes stripped) and, if the link starts with `http:`, a "Player's webpage" link.
- On the preferences page, if the saved bio is longer than `charlimit` (default 10,000), a warning is shown and the bio is cut to the limit immediately.

## Settings
| Setting | Description | Default |
|---|---|---|
| threshhold | DP threshold to enable this feature | 500 |
| charlimit | Character limit for Extended Biography | 10000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_extendedbio | Extended Biography text (colour codes allowed) | (empty) |
| user_extlink | Link to the player's external web page (include http://) | (empty) |

## Hooks
- `bioinfo` – shows the extended bio and link.
- `footer-prefs` – enforces the length limit.

## Database & files
Reads `accounts.donation`.

## Notes
- Runs on stock 1.1.x core (`bioinfo` and `footer-prefs` exist there); nothing Improbable Island specific.
- The prefs note says 500 points even if the setting is changed.
- **Security:** the link is printed with `rawoutput` without escaping, only checking that it starts with `http:`. A value such as `http:x" onmouseover="...` would inject HTML/JavaScript attributes into other players' view of the bio. It should be escaped with `htmlspecialchars`.
- `https:` links are not shown because only `http:` is accepted.
