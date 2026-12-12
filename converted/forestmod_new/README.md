# Forst Modification inspired by XChrisX for 1.1.1 DP Version

`forestmod_new.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Complete Healing (N gold)" link to the forest's Actions while the player is hurt and can pay: "Marco, the
flying healer" heals the player fully for the healer's price plus 5%, without the walk to the healer's hut. The
original also added three "till the end" search links (Slumber, Seek out, Thrillseeking) that fought a forest creature
automatically to the finish; on Resurrection those are gone (see Limits).

## Installing on Resurrection
1. Copy `forestmod_new.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `forestmod_new` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'forestmod_new'` to `resurrection_bundled_modules()` and
   `'forestmod_new' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestmod_new/forestmod_new.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **Healing is a POST and re-checks the gold.** The original healed and charged on a GET of the link, trusting that
  the link only showed when the player could pay. Now "Complete Healing" opens Marco's page (a GET that changes
  nothing), which shows the price and a "Complete Healing (N gold)" button: a form with a one-use action token bound to
  the price and the player's hitpoints. The POST, in `resurrection_player_mutation()`, works the price out again on
  the locked account and heals only if the player is alive, is hurt and has the gold; gold never goes below 0 and
  nobody is healed for free. Otherwise nothing changes and `resurrection_refuse_page()` offers the way back to the
  forest. After healing the forest's menu shows, as before.
- **"Till the end" links removed.** They linked to `forest.php?op=search&auto=full`. Resurrection's forest search is a
  form whose POST only takes the search type; it ignores `auto`, so these links were plain searches ("till the end"
  did nothing). Resurrection already has the equivalent: the fight page's "Until current enemy dies" / "Until End"
  automatic-fight buttons, shown when the game settings `autofight` and `autofightfull` allow them. The empty
  "Actions" heading that the turn check added is gone with them.
- The optional bonus from the `tynan` module is read only while that module is active, and cast to a number (on
  Resurrection an inactive module's preference is `NULL`, and `round(null)` is deprecated, which is fatal).
- The level's logarithm uses at least level 1, and the `healmultiply` result is read with a default; prices are whole
  numbers.
- The page's `op` is checked; anything but `heal` is refused.

## Limits on Resurrection
- **Overlap with the core:** the core's automatic fighting (game settings `autofight`, `autofightfull`) replaces the
  "till the end" links. If the owner wants those links back as shortcuts, they can only start a normal search.
- At level 1 a complete heal costs 0 gold, as at the core's healer (the price uses the level's logarithm).
- Heal-cost modifiers from other modules (`healmultiply`) apply, as in the original.

## Original
The unconverted module and its documentation: [`modules/forestmod_new.php`](../../modules/forestmod_new.php),
[`docs/modules/forestmod_new.md`](../../docs/modules/forestmod_new.md).
