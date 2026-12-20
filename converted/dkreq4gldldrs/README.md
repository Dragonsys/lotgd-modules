# Dragon kill requirement for guild leaders

`dkreq4gldldrs.php` · **Category:** Clan · **Version:** 2.0.1 · **Author:** Sixf00t4

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Sets how many dragon kills a player needs before they may found a new clan (3 by default). A player with fewer kills who is
not in a clan does not get the game's "Apply for a New Clan" link; a replacement link leads to the clan registrar, who sends
them away because they are still a farmboy. Players with enough kills, and players who are already in a clan, see no change.

## Installing on Resurrection
1. Unzip `dkreq4gldldrs.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `dkreq4gldldrs.php` in `modules/`, its banner and `LICENSE` in `assets/dkreq4gldldrs/` and this README in
   `docs/dkreq4gldldrs/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dkreq4gldldrs` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dkreq4gldldrs'` to `resurrection_bundled_modules()` and
   `'dkreq4gldldrs' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkreq | Dragon kills needed to found a new clan (a whole number) | 3 |

## Changes from the original
- Version raised from 20070207 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dkreq4gldldrs/dkreq4gldldrs.zip>). Nothing else changed from the tested 2.0.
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
The unconverted module and its documentation: [`classic-lotgd/dkreq4gldldrs.php`](../../classic-lotgd/dkreq4gldldrs.php),
[`docs/modules/dkreq4gldldrs.md`](../../docs/modules/dkreq4gldldrs.md).
