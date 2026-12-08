# Parse Test

`improbable-island/modules/parsetest.php` · **Category:** parse · **Version:** 2009-04-11 · **Author:** Dan Hall (CavemanJoe), ImprobableIsland.com
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A developer test page that fetches a World Community Grid member statistics XML file and prints one value as debug output. Not useful on a live server.

## What it does
- Adds "Parse XML file" to the superuser grotto.
- The page loads `http://www.worldcommunitygrid.org/stat/viewMemberInfo.do?userName=CavemanJoe&xml=true` with `simplexml_load_file()` and shows the member's total points with `debug()`. A "Refresh" link repeats the fetch.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – adds the grotto link (shown to anyone who can open the grotto; no flag check).

## Database & files
No tables. Calls the external World Community Grid URL above on every page view.

## Notes
- The user name is hard-coded. If the fetch fails it logs a debug line but then still reads properties of `false`, which gives PHP warnings (an error on PHP 8).
- Needs `allow_url_fopen`. The URL is a plain-HTTP endpoint that may no longer exist.
