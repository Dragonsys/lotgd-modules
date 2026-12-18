# Dragon kill requirement for guild leaders

`dkreq4gldldrs.php` · **Category:** Clan · **Version:** 2.0 · **Author:** Sixf00t4

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Sets how many dragon kills a player needs before they may found a new clan (3 by default). A player with fewer kills who is
not in a clan does not get the game's "Apply for a New Clan" link; a replacement link leads to the clan registrar, who sends
them away because they are still a farmboy. Players with enough kills, and players who are already in a clan, see no change.

## Installing on Resurrection
1. Copy `dkreq4gldldrs.php` into the game's `modules/` folder. Copy the `assets/dkreq4gldldrs` folder into the game's `assets/` folder.
2. Resurrection only installs modules on its bundled list. Add `'dkreq4gldldrs'` to `resurrection_bundled_modules()` and
   `'dkreq4gldldrs' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkreq | Dragon kills needed to found a new clan (a whole number) | 3 |

## Changes from the original
- Version raised from 20070207 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.
- `case footer-clan:` had an unquoted constant (an error in PHP 8); it is a quoted string now.
- The replacement link is given only to players who are not members of a clan (rank 0) and have too few kills. The original showed it to every player on every clan page.
- The requirement is also enforced when the new-clan form is posted (the game's `process-createclan` hook), so a player who
  types the address of the form, or posts it by hand, is refused with the registrar's answer; no clan is made and no fee is taken.
- The registrar's page is a normal game page with a link back to the clans. The module has its own banner picture
  (`assets/dkreq4gldldrs/scene.webp`), shown above that page through the game's `scene` hook (Resurrection Enhanced 1.8.0 or
  later). The picture shipped is a placeholder copy of another module's banner until I generate this module's own.

## Limits on Resurrection
- The requirement applies to founding a clan only; joining one is unchanged.
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).

## Original
The unconverted module and its documentation: [`modules/dkreq4gldldrs.php`](../../modules/dkreq4gldldrs.php),
[`docs/modules/dkreq4gldldrs.md`](../../docs/modules/dkreq4gldldrs.md).
