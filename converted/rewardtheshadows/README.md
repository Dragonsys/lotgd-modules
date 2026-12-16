# Reward the Shadows

`rewardtheshadows.php` · **Category:** Made By Night · **Version:** 2.0.1 · **Author:** Night

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
The Shades have a "Flourishing Spirits" link, under "Things to do". A spirit there offers a dead player a random gift box
(five equal chances): the spirit is offended and gives nothing; some favour; some extra torments; a new weapon name; a
new armor name. The number of tries a day is a setting.

## Installing on Resurrection
1. Copy `rewardtheshadows.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `rewardtheshadows` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'rewardtheshadows'` to `resurrection_bundled_modules()` and
   `'rewardtheshadows' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| attempts | How many times a player may reap a reward a day | int | 1 |
| mingravefights | Fewest torments a gift gives | int | 2 |
| maxgravefights | Most torments a gift gives | int | 4 |
| minfavor | Least favour a gift gives | int | 10 |
| maxfavor | Most favour a gift gives | int | 50 |
| newweapon | The weapon's new name | text | Shadow Sword |
| newarmor | The armor's new name | text | Shadow Cape |

| Preference | Description | Type | Default |
|---|---|---|---|
| attempts | Tries used today | int | 0 |

## Changes from the original
- Version raised from 1.7 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rewardtheshadows/rewardtheshadows.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`. Every preference and setting call names the module. A typo in the armor
  setting's label ("Name of the new Mane") was corrected.
- **The gift is a POST.** The original's gift was a link (`op=gimmie`) that rolled and paid out on every load of its
  address. It is now the button of a form with the game's one-use action token (scope `rewardtheshadows-gimmie`), run in
  `resurrection_player_mutation()` with the module's preference row locked, and it checks again that a try is left. A
  bare GET shows the question (or says no tries are left); a form sent twice, one from before a new day or from before the
  setting changed, and a forged post change nothing.
- **The tries are counted once.** The check used `>` instead of `>=` and the counter went up twice in most outcomes, so with
  one try a day a player got at least two. A try is now used once, whatever the box holds, and the limit is met exactly.
- **The weapon and armor gifts work.** The original compared (`==`) instead of assigning, so neither was ever renamed.
  The names are cut at the 50 letters the game's columns hold.
- The text of the gift outcomes printed a literal `%s` (the argument was missing).
- The favour and torment limits are read as whole numbers of at least 0, and ordered (a minimum above the maximum is
  swapped), so a bad setting cannot take favour or torments away or break the roll.
- A living player who finds the address is turned away.

## Limits on Resurrection
- None known.

## Original
The unconverted module and its documentation: [`modules/rewardtheshadows.php`](../../modules/rewardtheshadows.php),
[`docs/modules/rewardtheshadows.md`](../../docs/modules/rewardtheshadows.md).
