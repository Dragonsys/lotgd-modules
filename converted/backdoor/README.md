# Inn Backdoor

`backdoor.php` · **Category:** Inn · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds "Open the Backdoor" to the inn. Each time the door is opened, one of 15 small scenes shows: a cat chased by a dog,
a smelly alley, the weather, empty kegs, the barmaid and the bard kissing, the barkeep shouting to close the door, and so
on. A few scenes cost or give something: stepping in dung or being hit by a bird's droppings costs a point of charm, a
gold coin on the ground gives 1 gold, and a rat bite costs one forest fight.

## Installing on Resurrection
1. Copy `backdoor.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `backdoor` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'backdoor'` to `resurrection_bundled_modules()` and
   `'backdoor' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| male | Name of the man seen kissing | string, 50 | Seth |
| female | Name of the woman seen kissing | string, 50 | Violet |
| barkeep | Name of the bartender | string, 50 | Cedrik |

No preferences.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/backdoor/backdoor.zip>). Nothing else changed from the tested 2.0.
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`. The three settings had no type (a 255-character box); they are now
  `string` of 50 characters, and every `get_module_setting()` names the module.
- **The scene is rolled by a POST.** The inn link rolled the scene, and changed charm, gold and forest fights, on a GET.
  It now opens a page with one button, "Open the back door", a form with the game's one-use action token (scope
  `backdoor`). The roll and its change run in `resurrection_player_mutation()`. A bare GET of the page, a form sent twice
  and a forged post change nothing.
- **Scenes 11 and 12 no longer give the gold coin.** In the original a missing `break` let the barkeep yelling and the
  man on the keg fall through into "you find a gold coin", so those scenes paid 1 gold as well. The coin is scene 10 only.
- Charm never goes below 0 (the dung and bird scenes), and the rat's bite costs a forest fight only when one is left
  (otherwise it only hurts).
- The coin is logged with `debuglog`.
- The way back from the scenes, "(R) Return to Inn" in the original, is now "Return to the Inn" (shortcut I).

## Limits on Resurrection
- None known. The 15 scenes are chosen at random, so a test cannot force one; each was checked by substituting the roll.

## Original
The unconverted module and its documentation: [`modules/backdoor.php`](../../modules/backdoor.php),
[`docs/modules/backdoor.md`](../../docs/modules/backdoor.md).
