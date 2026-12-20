# The Cell

`thecell.php` · **Category:** PQcomp · **Version:** 3.0.1 · **Author:** Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A moderation "jail". Staff whose `thecell` preference is set get a **The Cell** link among the staff pages. The cell
("Interrogation Room") has a chat area (commentary section `thecell`); staff also see the online players in the room,
with a **Let Out** button beside jailed ones, and a name search to lock a player up. A jailed player is sent to the
cell on every page that is not a module page; mail, petitions and the MoTD show an "Access Restricted from the Cell!"
popup instead. The player's location is saved and blanked while in the room and restored on leaving.

## Installing on Resurrection
1. Unzip `thecell.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `thecell.php`
   in `modules/`, `lib/thecell.php` in `modules/lib/` and this README in `docs/thecell/`. The original keeps its page
   code in `modules/lib/thecell.php`; the layout is kept.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `thecell` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'thecell'` to `resurrection_bundled_modules()` and
   `'thecell' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.
4. Give each moderator access by setting their "Admin/Moderator Cell Access" preference in Accounts.

## Settings
None.

| Preference | Description | Type | Default |
|---|---|---|---|
| incell | In The Cell? | bool | No |
| commons | Cell Location (1 while in the room) | int | 0 |
| location | backup of user location | text | empty |
| thecell | Admin/Moderator Cell Access | bool | No |

## Changes from the original
- Version raised from 2.1 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/thecell/thecell.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard to both PHP files and removed their closing `?>`.
- **Every change is a POST.** 1.1.2 changed the cell on GET: loading the page entered the room, and "Let Out", the
  search result names, "Return to the Village" and "Return to the Grotto" were links. They are now buttons in forms
  with the game's one-use action token, each followed by a redirect back as before. The search form carries the CSRF
  field (`resurrection_require_post()`).
- **Entering:** a jailed player is entered (location saved and blanked, `commons` set) by the `everyhit` hook just
  before it sends them to the cell, as 1.1.2's hook did for `commons`. Anyone else who opens the cell page and is not
  yet in the room now sees an **Enter the Interrogation Room** button (with a Village link, and Grotto for staff)
  instead of being entered by the page load.
- **Bug fix that changes what the module does:** 1.1.2 saved the location on every load of the cell page, so Refresh
  (or a jailed player's next page) saved the blank location over the real one, and leaving restored a blank location.
  The location is now saved only when it is not blank.
- **Bug fix:** the list of players in the room read the name of a row that was not there when a player was in the
  room but no longer online (a PHP 8 warning, fatal here; in 1.1.2 a blank entry). Such players are now skipped. The
  counter `$j` is initialised.
- Sending, letting out, the search and "Return to the Grotto" now check the viewer's `thecell` preference (403
  otherwise); a jailed player cannot use "Return to the Village". 1.1.2 relied on forced navigation for both.
- The `everyhit` hook read `$_SERVER['argv']` and `$_SERVER['argc']`, which are undefined on a web server today (a
  fatal warning for every page of a jailed player). The check they fed never matched anyway (the "nonono" page is
  `runmodule.php`, which is never redirected), so it was removed.
- All SQL uses bound parameters. The name search's `whom` went into `LIKE '%...%'` unescaped (SQL injection, noted in
  the doc); it is now a bound value. An unused query (online accounts, whose result was never read) was removed.
- The "Let Out" link's inline `style` colour was removed; names and labels are escaped; the result table uses the
  game's `trhead`/`trlight`/`trdark` rows without presentational attributes; the search field has a label.
- An unknown `op` is refused with `resurrection_refuse_page()` and changes nothing.

## Limits on Resurrection
- As in the original, a jailed player is redirected away from every non-module page, including signing out and the new
  day, until let out; any module page (`runmodule.php`) is still reachable.
- The cell page is a player page, not a staff-shell page; its staff link appears among the staff navigation's module
  editors through the `superuser` hook.
- The `biostat` redirect is kept; a jailed player cannot reach a bio anyway.
- Blanking the location hides the player from location-based lists while in the cell; the village puts a blank or
  unknown location back to the main village.

## Original
The unconverted module and its documentation: [`classic-lotgd/thecell.php`](../../classic-lotgd/thecell.php),
[`classic-lotgd/lib/thecell.php`](../../classic-lotgd/lib/thecell.php), [`docs/modules/thecell.md`](../../docs/modules/thecell.md).
