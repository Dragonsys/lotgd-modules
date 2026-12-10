# Clan Admin Functions

`clanadmin.php` · **Category:** Clan · **Version:** 2.0 · **Author:** Oliver Brendel

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Lets clan leaders close their clan to new applications. In the clan hall, leaders and founders see "Open Clan for
Applications" or "Close Clan for Applications" under "Clan Administrative". A player who then opens the application
page for a closed clan is told "Sorry, this clan does not accept applications." and cannot apply.

## Installing on Resurrection
1. Copy `clanadmin.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'clanadmin'` to `resurrection_bundled_modules()` and
   `'clanadmin' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None. The closed flag is kept per clan (object preference `clanclosed` on type `clanadmin`).

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing `?>`.
- Opening or closing the clan is now a POST: the clan hall link opens a page with one button ("Close Clan for
  Applications" / "Open Clan for Applications"), sent with `resurrection_content_form()` and checked with
  `resurrection_consume_action()`, because it changes stored data. Before, the GET link changed it at once.
- The run page now checks that the player is in a clan and has rank Leader or higher, on the GET and on the POST; a
  player who is not is refused in the game's frame (`resurrection_refuse_page()`, 403) with a link back to the clan
  hall. The original relied only on the link being offered to leaders.
- **Bug fix (doc Notes):** removed the leftover `set_module_objpref("clans", <clan>, "filename", $url)` at the end of
  the run page. `$url` was undefined (fatal on Resurrection) and it wrote into another module's data.
- The refusal on the application page uses `resurrection_refuse_page()` (409, with "Back to the clan pages") instead
  of a second `page_header()` / `page_footer()` from inside the `header-clan` hook. It stops both the application
  form (GET) and its POST, so nothing is changed.

## Limits on Resurrection
- As in the original, only the application page is blocked; the clan list and the "Apply for Membership" list still
  show closed clans.
- Test in a live game: as a clan leader, open the clan hall, follow "Close Clan for Applications" and press the button;
  the hall then offers "Open Clan for Applications". As a clanless player, pick that clan from "Apply for Membership
  to a Clan": the refusal page should show with "Back to the clan pages".

## Original
The unconverted module and its documentation: [`modules/clanadmin.php`](../../modules/clanadmin.php),
[`docs/modules/clanadmin.md`](../../docs/modules/clanadmin.md).
