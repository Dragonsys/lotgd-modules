# PQ LotGD Utils

`classic-lotgd/lotgdutil.php` · **Category:** Administrative · **Version:** 1.47 · **Author:** Lonny Luberts; SU Priv and Dev Test by Kevin Hatfield - Arune; Letter Opener by Sixf00t4
**Requires:** None
**Source:** lotgdutil0.zip from dragonprime-reborn.ca

## Summary
A bundle of admin utilities (MySQL process killer, admin notices, log cleanup, code search, nav fixer, module version checker, letter opener, developer test area, character reset). Most of the tools live in helper files that are not present in this repo, and the always-on process killer uses `mysql_*` functions that do not exist on PHP 7+, so this module should not be enabled as-is.

## Resurrection compatibility
**Not planned for conversion.** It needs helper files that were never published.

## What it does
- **Admin notices:** shows `villagenote` in the village, `indexnote` on the login page and `everyhitnote` on every page (HTML allowed).
- **Dead process killer (every page hit):** if `dokill` is on (default), runs `SHOW FULL PROCESSLIST` and `KILL`s sleeping connections idle longer than `timeout` seconds — on the game's database only, or on any database if `killall` is on.
- **HP clamp:** for players whose `hpfix` pref is 0, hit points are capped at max hit points on every page.
- **Grotto:** adds a "LotGD Utils" nav group with links to each tool, shown per user by prefs (`developer`, `letteraccess`, `administrate`, `fix`, `modadmin`, `access`). Also prints the number of players logged in today and a count of PHP code lines in the install (`showplayercount`, `codecount`).
- **Log cleanup (each new day):** if `cleanlogs` is on, deletes debug log, fail log and referer rows and closed petitions older than the chosen periods.
- **Survival reset:** for users with `noincrement`, resets the bladder, odor and usechow (hunger) prefs on new day.
- **Petition and user editor:** on a viewed petition, users with `fix` get "Fix This Users Navs"; in the user editor, users with `access` get a "Reset Character" link.
- **Developer:** users with `developer` > 0 get a "Developer Test-Mod" nav in the village; level 2 also gets a charstats link.
- The tools themselves (code search, fix navs, check module versions, letter opener, dev test, character reset, process list) and the install routine are in `modules/lib/lotgdutil_*.php`.

## Settings
| Setting | Description | Default |
|---|---|---|
| timeout | Idle seconds before a sleeping MySQL process is killed | 60 |
| dokill | Kill dead processes | 1 |
| killall | Kill dead processes on all databases | 0 |
| codecount | Show code line count in the Grotto | 1 |
| showplayercount | Show players-today count in the Grotto | 1 |
| cleanlogs | Perform extra log cleanup | 1 |
| debuglog | How long to keep debug logs (2 days – 1 month) | (none) |
| faillog | How long to keep fail logs | (none) |
| referers | How long to keep referer logs | (none) |
| closedpetitions | How long to keep closed petitions (2–7 days) | (none) |
| villagenote | Village notice | (empty) |
| indexnote | Login page notice | (empty) |
| everyhitnote | Notice on every page | (empty) |
| verbose | Verbose mode for version check | 0 |
| showdonthave | Show modules I don't have in version check | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| modadmin | MySQL process list access | 0 |
| access | Code search access (also gates Reset Character) | 0 |
| noincrement | Reset hunger/bladder/odor every new day | 0 |
| fix | Can fix navs | 0 |
| administrate | Check module versions access | 0 |
| letteraccess | Letter opener access | 0 |
| developer | Developer access: 0 none, 1 non-privileged, 2 privileged | 0 |
| hpfix | Let hit points exceed max hit points | 1 |

## Hooks
- `charstats` – developer test link for level 2 developers.
- `village` – developer nav and village notice.
- `index` – login page notice.
- `everyhit` – every-page notice, process killer, HP clamp.
- `superuser` – tool navs, player count, code line count.
- `newday` – survival pref reset or log cleanup.
- `footer-viewpetition` – "Fix This Users Navs" link.
- `footer-user` – "Reset Character" link.

## Database & files
- Deletes from `debuglog`, `faillog`, `referers`, `petitions`; reads `accounts` and `petitions`. Issues `KILL` on MySQL connections.
- Expects helper files `modules/lib/lotgdutil_install.php`, `_codesearch.php`, `_fixnavs.php`, `_checkmodvers.php`, `_letteropenner.php`, `_devtest.php`, `_resetchar.php`, `_listproc.php`. **None of these are in the repo**, so install skips its setup and every tool page fails.
- The download URL points at pqcomp.com; the version checker presumably calls out to external servers (code not present).

## Notes
- **PHP 7+:** the `everyhit` hook calls `mysql_query`, `mysql_fetch_assoc` and `mysql_free_result`, removed in PHP 7. With `dokill` on (default) this is a fatal error on every page once the module is active.
- Even on old PHP, killing other sleeping connections every page hit can drop persistent or other applications' connections; with `killall` it affects every database on the server.
- `lotgdutil_run()` itself has no superuser checks; all access control was in the missing helper files and in which navs are shown.
- The log cleanup runs on every player's new day; users with `noincrement` skip it because of the `elseif`. The enum settings have no defaults, and the "4 days" option for logs has the value `4days`.
- `pqcountcodelines()` recurses using paths relative to the current directory, so it miscounts subfolders, and it rereads every PHP file on each Grotto visit.
- The petition hook puts `httpget('id')` into SQL unescaped; this is a superuser page reached through offered navs, so it is a hardening issue only.
