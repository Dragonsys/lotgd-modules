# Chatrefresh Tool

`classic-lotgd/ajax_chat.php` · **Category:** General · **Version:** 1.0 · **Author:** Rohen von Falkenbruch
**Requires:** None
**Source:** lotgd-archivist/dragonprime_lotgd.de (2022-08-02/modules)

## Summary
Optional automatic chat and mail refresh every 10 seconds for players who switch it on. It only emits JavaScript; the server side it calls (`ajax.php`) is a core file from the original German server and is not part of stock 1.1.x or this module.

## Resurrection compatibility
**Not planned for conversion.** Its auto-refresh is inline JavaScript, which Resurrection refuses, and it calls an `ajax.php` from another server's core that LotGD does not have.

## What it does
- Players get a preference "Aktiviere automatisches Update der Chats" (enable automatic chat updates).
- When it is on, every commentary area adds a script that every 10 seconds requests `ajax.php?op=mail` (written into the element with id `mail`) and `ajax.php?op=content&section=<section>` (written into the element with id `commentary`).
- It also stores the current script name, request URI and time in prefs, presumably for `ajax.php` to use.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_autorefresh | Enable automatic chat updates | No |
| script | Script name (internal) | |
| request | Request URL (internal) | |
| allowednavs | "My navs as array" (internal, no longer written) | |
| activatetime | Last refresh, for timeout (internal) | |

## Hooks
- `insertcomment`: if the player enabled auto-refresh, saves script/request/time and outputs the refresh JavaScript.

## Database & files
No tables. Needs a core `ajax.php` with `op=mail` and `op=content`, and template elements with ids `mail` and `commentary`; none of these come with the module.

## Notes
- Without the matching `ajax.php` the requests fail silently (the handler only acts on HTTP 200).
- An `everyfooter` handler that saved allowed navs is commented out; the `allowednavs` pref is unused.
- `ajax_chat_run()` is empty.
