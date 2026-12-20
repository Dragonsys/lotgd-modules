# Itemdat Editor

`itemdat_editor.php` · **Category:** Administrative · **Version:** 1.0.1 · **Author:** Antic

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
An item database ("itemdat") with class-based rules. Staff with the mount editor flag define item prototypes (name,
class, owner, description, three free values, three prices and an optional buff) and a rule per item class: drop rates
from monsters, in PvP and on death, where and from which monsters a class drops, dragon kill and level limits, a "new
class" for copies, deletion on dragon kill, daily buffs, a day counter and random daily activation. The module then
hands out items after won fights, lets PvP winners loot one, takes one on death or dragon kill, applies item buffs and
counts down counters each new day, and once a day rolls random activations and clears items of deleted accounts. Other
modules (shops, the `rsequip` backpack, houses) use the `itemdat` table for the items themselves. The text was
translated from German.

## Installing on Resurrection
1. Copy `itemdat_editor.php` and the `itemdat_editor/` folder into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `itemdat_editor` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'itemdat_editor'` to `resurrection_bundled_modules()` and
   `'itemdat_editor' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. The editor is under Module editors,
   "Item Editor", for staff with the Edit Mounts flag.

## Settings
None. No player preferences. The module keeps its data in two tables, `itemdat` (items, prototypes and owned copies)
and `itemclass` (one rule per class), made on install and kept on uninstall.

## Changes from the original
- Version raised from 0.6.04 to 1.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/itemdat_editor/itemdat_editor.zip>). Nothing else changed from the tested 1.0.0.
- Added the entry guard to every PHP file; dropped the closing `?>`; the files are saved as UTF-8 (the editor page was
  Latin-1) with Unix line ends.
- The support files moved from `modules/itemdat/` to `modules/itemdat_editor/` (the module's own folder), with the same
  file names; every include names the new folder.
- Translated every player-facing and staff-facing text from German into plain English, keeping the colour codes and
  meaning: the drop, loss and full-backpack messages, the PvP mail lines, the new-day lines ("But only for today."), the
  editor's labels, buttons, help notes and messages. Table and column names are unchanged. The help notes avoid commas
  (a note ends at its first comma) and use `` `7 `` where the original used `` `8 ``, which Resurrection prints as text.
- **Tables.** `TYPE=MyISAM` (refused since MySQL 5.5) is now `ENGINE=InnoDB` with `utf8mb4`, so the hooks' writes take
  part in the game's transactions. `itemclass.nclass` had no default, so strict MariaDB refused any rule saved without
  it; it now defaults to `''`. The meaningless `AUTO_INCREMENT=2210` on `itemclass` (no auto-increment column) is
  dropped; `itemdat` keeps it. The column `count` is quoted in every query.
- **SQL.** Every query binds its values (`db_query($sql, true, [...])` with `?`); class lists are bound `IN (?,...)`
  lists. The player's name, item names and descriptions, class names and ids were written into SQL unescaped (doc
  Notes); a name with an apostrophe broke the query.
- **Editor security.** The page had no staff check at all (only its Grotto link did); it now calls
  `check_su_access(SU_EDIT_MOUNTS)`. Every change is a POST with the game's CSRF token and a one-use action token:
  activate or deactivate a class's items or one item, delete a class's items, delete one item, save an item, save or
  delete a class rule. The original did all of these on GET links with browser `confirm()` pop-ups. Deleting asks first
  on a page from the server (`resurrection_staff_question()`); activating and deactivating can be set back and ask
  nothing.
- **Editor input.** The save no longer writes arbitrary `$_POST` keys into the SQL (doc Notes): only the form's own
  fields are accepted, each checked (text up to the column's 100 characters, the description up to 64 KB, the owner id
  a whole number, Yes/No fields 0 or 1, the drop rates 0-100, the DK and level limits -128 to 127 to fit their tinyint
  columns; an empty DK box is 0 as before). A refused form says why and changes nothing. An item now needs a class (an
  item without one could not be reached from the class list). The class and item id in the address are checked too.
- **Item buffs.** The editor builds the buff as before (no buff name, no buff; an empty schema takes the buff name; empty
  and `0` values are left out), but `stripslashes()` (for the long-gone magic quotes) is no longer applied, and the buff
  is checked against the game's buff rules before it is saved: it needs rounds (-1 or 1 to 100000), numbers in the
  number fields, and an effect and no-damage message when it has regeneration, helpers, life drain or a damage shield
  (Resurrection's training and PvP refuse such a buff without them). The "Message on a new day" field (`newday`) is kept
  in the stored buff for other modules, but it is no buff field the game knows (1.1.2 never showed it either), so it is
  left out when the buff is applied.
- **Editor layout.** The class overview and the item list are the game's staff tables (`lib/admin_table.php`) with an
  Actions column, in the staff shell (`superusernav()`); no inline style, `bgcolor` or `onClick`. The item list keeps 25
  items a page with Previous/Next page links. The item page shows the item read-only with an Edit button. Page title and
  Module editors link: "Item Editor". After a change the page shows the class overview (or the item list) with a line
  saying what was done, instead of a redirect.
- **New day.** Buffs are applied with `apply_buff()` after the game's buff check; a stored buff the game refuses is
  skipped with a debug log line instead of failing the player's new day. The counter (`itemv3`) is counted down per item
  with its new value bound (text in it counts as 0, as MySQL compared it, so it is not counted down); the expired items
  of counter-and-buff classes (counter 1 or less) are deleted or returned to the pool by id. Strict MariaDB would have
  refused the original's `itemv3-1` and `itemv3<=1` on a text value in an UPDATE or DELETE.
- **Hooks.** Every value read from `$args` or a query result is checked before use (a fight with no drop, a PvP target
  without an id). The victory hook's monster list loop read one entry past the end (doc Notes), and an empty entry (a
  doubled or trailing comma) now matches nothing, as PHP 5's `strstr()` did, instead of every creature. The PvP hooks
  read the opponent's name from `$args['badguy']` (`$args['creaturename']` never existed there, so 1.1.2 printed and
  stored an empty name). `ownername` is cut to its 100 characters.
- **PvP loss bug.** When the winner's `rsequip` backpack was full, the original still told the loser the item was lost
  and lowered the loser's backpack count, though the item stayed with the loser. Now the item, the count and the message
  all stay; the winner's mail still says the backpack was full. The backpack count never goes below 0.
- **Once a day.** The orphan check (items of deleted accounts) is one query (`NOT EXISTS`) instead of one query per item;
  the deletes and returns are the same. The random activation sets an item only when the roll differs, as before.

## Limits on Resurrection
- The `rsequip` backpack module (optional: full backpack checks and counts) is not part of Resurrection unless it is
  converted too; without it the checks are skipped, as in the original. Shops and houses that sell or use the items
  are separate modules.
- `battle-victory` and `battle-defeat` fire for every fight that uses the battle engine (forest, training, PvP and the
  graveyard), as in 1.1.2; a class's "Where it drops" is matched against the fight type (`forest`, `pvp`, `train`,
  `graveyard`...). Resurrection has no `travel` fights (no Cities module) and only one village, so "Location" can only
  name the village.
- `newday-runonce` runs from the game's daily maintenance (`cron.php` or the web cron), not from a player's page.
- A buff saved before this version (or by another module) that the game refuses is skipped on new days; open and save
  the item in the editor to see what it needs.
- Unsure: class names are passed URL-encoded in the editor's links (`xxx.Prot` stays as it is, a space becomes `%20`).
  That the game's navigation check accepts such encoded addresses was read from the code, not tried.

## Original
The unconverted module and its documentation: [`classic-lotgd/itemdat_editor.php`](../../classic-lotgd/itemdat_editor.php),
[`classic-lotgd/itemdat/`](../../classic-lotgd/itemdat/), [`docs/modules/itemdat_editor.md`](../../docs/modules/itemdat_editor.md).
