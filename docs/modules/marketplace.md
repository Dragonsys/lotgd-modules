# Market Place

`classic-lotgd/marketplace.php` · **Category:** General · **Version:** beta 2 · **Author:** Nightborn, compiled from Eliwood's 0.9.7
**Requires:** None
**Source:** multiserverchat10x.zip from dragonprime-reborn.ca

## Summary
A German-language cross-server chat area ("Marktplatz von Renais"): several chat rooms whose comments are stored on a central remote server shared by multiple LotGD games. Depends on an external host that almost certainly no longer exists.

## Resurrection compatibility
**Not planned for conversion.** Its chat rooms are on a remote server that no longer exists.

## What it does
- Adds "Marketplace" to the village nav.
- The page has seven rooms, each with German flavour text and its own verb: Marktplatz (market, default), Waldrand (forest edge), Taverne, Garten, Spielwiese (playground), Erholungszone (rest area) and Verfallener Tempel (ruined temple), plus a link back to the village.
- Comments are read with `file()` from `<host>/serverscript.php?section=<room>`; each line is a PHP-serialized row (author, comment). Up to 30 are shown, with paging links ("Letzte", "Vorherige", "Aktualisieren", "Nächste", "Neuste").
- Posting submits a form directly to `<host>/serverscript_insert.php` with the comment, room, player name, acctid, return URL, this server's URL and `serverid`. The remote server then redirects back.

## Settings
| Setting | Description | Default |
|---|---|---|
| path | Path of the game from the domain root | / |
| serverid | Unique server id assigned by the chat host | (empty) |
| host | Chat server URL | http://eliwood.dyndns.org/logd |

## Player preferences
None.

## Hooks
- `village`: Marketplace link.

## Database & files
No tables. External URL: the `host` setting (`serverscript.php`, `serverscript_insert.php`). The server-side scripts are not included in this repo.

## Notes
- Default host `eliwood.dyndns.org` is very likely dead; the page will show only fetch warnings.
- Data from the remote host is passed to `unserialize()` (object-injection risk if the host is hostile or taken over) and the author name is printed without escaping.
- Players' names and account ids are sent to a third-party server, and the post form's hidden author/acctid fields are trusted by that server, so impersonation there is possible.
- Code at file load prints the source of `marketplace.php` when `?op=download` is in the URL; in normal runmodule use the relative path does not exist and a warning is printed instead.
- The village hook uses undefined `$schemas`/`$texts` (should be `$args`), so the link lands in whatever nav section is current.
- German text is stored in Latin-1; `HTMLEntities()` on PHP 5.4+ (UTF-8 default) returns empty strings for comments containing umlauts.
