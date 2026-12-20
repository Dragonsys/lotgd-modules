# Character Cleanup

`charclean.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tool for megausers that runs the game's character expiry by hand. You give a number of days; every account that has
not been signed in for longer than that, and holds none of the game's never-expire or high staff flags, is deleted
the way the game's own daily expiry deletes it (mail, news, comments, module data and all). Before anything is
deleted the page tells you how many accounts it found and names the first fifteen.

## Installing on Resurrection
1. Copy `charclean.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `charclean` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'charclean'` to `resurrection_bundled_modules()` and
   `'charclean' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. The tool appears as Character Cleanup in
   the staff navigation for megausers.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/charclean/charclean.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- The original called `char_cleanup()` for each account. In Resurrection that function only works inside an open
  transaction and does not remove the account's own row, so the module now uses the game's expiry service
  (`resurrection_expire_account()`), which deletes each account in its own transaction, checks the expiry rules again
  under a lock and lets other modules veto a deletion. The result page lists accounts a module kept, accounts that
  failed and accounts that were no longer eligible.
- Only a megauser opens the page. Both steps are POST forms with a one-use token; the page no longer deletes from a
  link.
- The days must be a whole number from 1 to 36500 (anything else is refused with nothing changed). The original
  built its SQL with the typed number in it; the rules and the date are now bound values.
- The account you are signed in with is never deleted, whatever its last visit.
- The count, the date and the first names are shown on a page from the server and the deletion needs a second answer.
  If the list of accounts changed between the question and the answer,
  the answer is refused and nothing is deleted. A repeated answer does nothing.
- The run is written to the game log (category "char expiration") with the days, the staff login and the game's
  own summary.

## Limits on Resurrection
- The game's expiry rules decide who is kept: any account holding a megauser, user editing, game settings editing,
  donation editing, infinite days, developer, raw SQL or never-expire flag is never offered. An account that only
  has the comment moderation flag can be deleted.
- A module that vetoes an expiry keeps its account; the page says how many.

## Original
The unconverted module and its documentation: [`classic-lotgd/charclean.php`](../../classic-lotgd/charclean.php),
[`docs/modules/charclean.md`](../../docs/modules/charclean.md).
