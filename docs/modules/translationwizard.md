# Translation Wizard

`classic-lotgd/translationwizard.php` · **Category:** Translations · **Version:** 1.46 · **Author:** Written by Oliver Brendel, based on the untranslated.php by Christian Rutsch, Filescan by Edorian
**Requires:** None
**Source:** translationwizard.zip from dragonprime-reborn.ca

## Summary
An admin tool for translating the game: a much richer replacement for the core `untranslated.php` that lets translators work through untranslated texts by namespace, clean up the tables, scan module source for translatable strings, and pull/push translation packs from a central translation server.

## What it does
- Only for staff with the **Translator** superuser flag. Adds **Translation Wizard** under "Actions" in the grotto (and can hide the core Untranslated Texts link via `blocktrans`).
- Main features (grotto pages, `op` = a file in `modules/translationwizard/`):
  - **Restart / default**: translate a random untranslated text in the current language.
  - **Translate by Namespace** (`list`), **Overview** (counts per namespace).
  - **Check for duplicate entries** (`check`) and **Fix** (removes untranslated rows that already have a translation).
  - **Check for known translations** (`known`): offers existing translations of identical texts for reuse.
  - Advanced view: **Search+Edit** and **Search+Replace** in the translations table, **Truncate** the untranslated table, **Delete empty namespace rows**, **Scan Modules** (parses module files for `output()`/`addnav()` etc. strings and inserts them into `untranslated`).
  - **Central Translations** (advanced view, unless `blockcentral`): **Pull** translation `.sql` files from `lookuppath` (or a chosen mirror) into the `temp_translations` table, **Insert missing translations** from it, **Push** (export your translations as SQL for a namespace, or dump all to the datacache folder), and truncate the pulled table.
  - **Change current scheme** sets the translator's language; **Show Versionlog** displays `versions.txt`.
- If `restricted` is on, only users with the `allowed` pref see the search/edit/replace/truncate links.
- **Module manager integration**: with `autoscan`, installing a module scans it and adds its strings to `untranslated`; with `translationdelete`, uninstalling a module offers to delete its translations.
- Install notes from `Readme_first.txt`: copy both the main file and the folder; translator rights are required; disable the old Newbie Island module on pre-1.1.0 servers (it blocks extra grotto navs).

## Settings
| Setting | Description | Default |
|---|---|---|
| blocktrans | Block the Untranslated Text link in the grotto | 0 |
| query | Use nested query (not for older MySQL servers) | 0 |
| page | Results per page for fixing/checking | 20 |
| restricted | Wizard restrictions for some users | 0 |
| autoscan | Scan modules on install and insert into untranslated | 0 |
| translationdelete | Ask whether to delete translations when a module is uninstalled | 0 |
| blockcentral | Block the Central Translations section | 0 |
| lookuppath | URL of the central translations server | http://translations.nb-core.org |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| language | Language scheme for the wizard (from the server languages) | |
| allowed | Unrestricted access when restrictions are on | 0 |
| view | Use advanced view | 0 |

## Hooks
- `superuser` – Translation Wizard link (translators only).
- `header-modules` – autoscan on install, translation deletion on uninstall.

## Database & files
- Creates table `temp_translations` (tid, language, uri, intext, outtext, author, version); dropped on uninstall.
- Reads/writes core tables `translations` and `untranslated`; uses module objprefs for pulled file dates.
- 33 helper files in `modules/translationwizard/` (one per operation, plus `scanmodules_func.php`, `build_nav.php`, `errorhandler.php`, `translationwizard_dohook.php`), `versions.txt`, `Readme_first.txt`.
- External: `lookuppath` + `/files.txt`, `/mirrors.txt` and `/<namespace>.sql` via `pullurl()`. The default server is likely offline.

## Notes
- **Security:** Pull executes the SQL text downloaded from the central server or mirror (after checking only that the first line contains "Verified"), so whoever controls that server or the network path can run arbitrary SQL on the game database. A mirror URL can also be posted by the translator. Keep `blockcentral` on unless you trust the source.
- POSTed translation texts are put into SQL unescaped (e.g. `randomsave.php`, `save_single.php`); on PHP 5.4+ any apostrophe breaks the query, and translators can inject SQL. Access is limited to translators.
- The page to run is chosen by `require("./modules/translationwizard/$op.php")` with `op` from the URL; forced navigation limits this to offered links, but there is no whitelist. The `restricted`/`allowed` check only hides links and is not re-checked on the pages.
- The file defines `OVERRIDE_FORCED_NAV` when loaded; `runmodule.php` already defines it, so this has no effect.
- Uses `each()` in many files (removed in PHP 8).
