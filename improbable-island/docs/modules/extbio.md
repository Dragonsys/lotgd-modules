# External Bio Link

`improbable-island/modules/extbio.php` · **Category:** Social · **Version:** 2009-11-20 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A public character biography page (`runmodule.php?module=extbio&char=<login or id>`) that can be linked from outside the game without logging in. It contains an SQL injection reachable by anonymous visitors and must be fixed before use.

## What it does
- Takes `char` from the URL: a number is treated as an account id, anything else as a login name.
- Shows a copy of the core bio page: name, clan and rank, title, level, online status, resurrections, race, gender, specialty, mount, dragon kills, bio text, and the player's last 100 news entries.
- Fires the usual bio hooks (`biotop`, `clanranks`, `specialtynames`, `bio-mount`, `biostat`, `bioinfo`, `bioend`) so other modules can add to it.
- The module registers no hooks of its own; links to it have to be added elsewhere.

## Settings
None.

## Player preferences
None.

## Hooks
None registered.

## Database & files
Reads `accounts`, `clans`, `mounts` and `news`.

## Notes
- **Security:** `allowanonymous` is set, so logged-out visitors reach the page without forced navigation, and the non-numeric `char` value is placed unescaped in `WHERE login = '$char'`. Anyone can inject SQL through the URL. Escape it (or look up by numeric id only) before enabling.
- Uses `each()`, removed in PHP 8. `$return` is undefined.
- `allowanonymous` is the string "true" rather than a boolean (works, since it is truthy).
- Otherwise nothing Island-specific; it would run on stock core once the injection and `each()` are fixed.
