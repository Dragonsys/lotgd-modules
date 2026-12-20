# Gallows

`classic-lotgd/gallows.php` · **Category:** Village Gallows · **Version:** 2.0 · **Author:** Eth
**Requires:** None
**Source:** gallows.zip from dragonprime-reborn.ca

## Summary
A village decoration that publicly lists "condemned" (banned or troublesome) players with a reason, maintained by staff through a small Grotto editor. The author notes it was written to embarrass problem players and is not suitable for every server.

## Resurrection compatibility
**Not planned for conversion.** A public shame list for troublemakers.

## What it does
- In the village set by `gallowsloc`, the village description gets a line about gallows with a **[take a closer look]** link.
- The page lists up to `gallowslimit` entries (name and reason) from the gallows table, or says nobody is hanging today. Then back to the village.
- **Grotto editor**: staff with the `SU_EDIT_MOUNTS` flag get "Gallows Editor" under Editors. They can view, add, edit and delete entries (free-text name up to 50 chars and reason up to 200 chars; not linked to real accounts).

## Settings
| Setting | Description | Default |
|---|---|---|
| gallowslimit | How many people to list | 5 |
| gallowsloc | Village where the gallows appear | game's default village name |

## Player preferences
None.

## Hooks
- `village-desc`: adds the gallows text and link in the chosen village.
- `changesetting`: follows a rename of the village.
- `superuser`: adds the Gallows Editor link for `SU_EDIT_MOUNTS` users.

## Database & files
Creates table `gallows` (`id`, `name`, `reason`) on install; uninstall leaves it in place. Readme: `modules/gallows/readme.txt` (just drop in and activate). Provides a `gallows-editor` hook for other modules.

## Notes
- The CREATE TABLE uses `TYPE = InnoDB`, which MySQL 5.5+ rejects (needs `ENGINE=`), so the table will not be created on modern servers.
- The editor saves the POSTed name and reason straight into SQL (double-quoted, unescaped). Only staff can reach the form, but any quote character breaks the query and it is injectable by an editor.
- The editor op itself does not re-check superuser rights; it relies on the Grotto link being the only way in.
- Entries are output with HTML enabled, so editors can insert markup.
- `translate_inline("$name")` on the listing page uses an undefined variable (harmless).
