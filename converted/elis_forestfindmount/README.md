# Forestfindmount

`elis_forestfindmount.php` · **Category:** Eliwoods Module · **Version:** 2.0.1 · **Author:** Eliwood

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event in which a player without a mount sees a young wild animal (a random id between the lowest and highest
in the mounts table) and can try to catch it with a rope. A catch (2 chances in `catchchance` + 1, about 8% at 25)
gives that mount and its buff; a miss costs a forest fight. Saying no, already having a mount, or an id with no mount
behind it sends the player back to the forest, one forest fight poorer.

## Installing on Resurrection
1. Unzip `elis_forestfindmount.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `elis_forestfindmount.php` in `modules/` and this README in `docs/elis_forestfindmount/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `elis_forestfindmount` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'elis_forestfindmount'` to `resurrection_bundled_modules()` and
   `'elis_forestfindmount' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| catchchance | The second argument of the catch roll `e_rand(0, catchchance)`; the catch succeeds on the top two results (10-100) | 25 |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/elis_forestfindmount/elis_forestfindmount.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>` and the top-level `require_once "common.php"` (the game has already
  loaded it).
- **The German branch is gone, and with it the `sourcelang` setting.** It had no default, so the German texts ran
  until the settings were saved, and its "Einfangen" link passed the mount's *name* as its id, so a catch set
  `hashorse` to nothing. The English texts, the module's intended default, are the only ones.
- `catchchance` was declared `range,10,100,25` with no default (the 25 was read as the slider step). With no value
  the catch compared against `"" - 2`, a TypeError on PHP 8. It is now `range,10,100,1|25`: default 25, step 1.
- The mount ids are local variables instead of constants (`define()` twice in one request is a warning, which stops
  the page on Resurrection).
- `$_GET['op']` and `$_GET['mountid']` are read with `httpget()` (an undefined key is a warning); the mount id is cast
  to an integer and bound into the query, no longer written into the SQL text.
- The catch reads the mount's stored buff as the stables do (`ScalarState::read()` and `BuffState::mount()`), not with
  `unserialize()`; a malformed buff is not applied (the mount is still caught, and the new day applies its buff).
- After a catch the module loads the new mount for the page (`getmount()`, as the stables do). The stat bar read the
  mount loaded at the start of the request, which for a player who had none is empty, and the page stopped with an
  error on Resurrection (1.1.2 only noticed the missing name).
- A catch for a mount that was deleted after it was offered says the shade has gone and changes nothing (1.1.2 read
  keys of `false`).
- The debug line uses the game's line code instead of `nl2br()`; debug output still shows only to staff with the
  debug flag.

## Limits on Resurrection
- As in 1.1.2, any mount in the table can be caught, including inactive ones; mount costs, dragon-kill requirements
  and places are ignored, and an id that is a gap in the table means no animal.
- Saying "Forget it" costs a forest fight, as in 1.1.2.

## Original
The unconverted module and its documentation:
[`classic-lotgd/elis_forestfindmount.php`](../../classic-lotgd/elis_forestfindmount.php),
[`docs/modules/elis_forestfindmount.md`](../../docs/modules/elis_forestfindmount.md).
