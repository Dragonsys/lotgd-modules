# Funk & Wagnalls

`funkwagnalls.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Deedee & Mentaloid

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A shop where a player of at least level `minlevel` (default 15) pays `costgold` gold, `costgems` gems and the `maxgold`
gold to be stored, and gets an enchanted mayonnaise jar holding that gold. The jar survives the dragon kill (the gold
on hand does not). Once the player is below `minlevel` again (after the dragon kill) the shop lets them open the jar and
take the gold back. A player has one jar at a time.

## Installing on Resurrection
1. Copy `funkwagnalls.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `funkwagnalls` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'funkwagnalls'` to `resurrection_bundled_modules()` and
   `'funkwagnalls' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| minlevel | Minimum level to buy a jar (and the level the player must be below to open it) | int | 15 |
| maxgold | Gold the jar holds | int | 3000 |
| costgold | Gold the jar costs (on top of the gold stored) | int | 3000 |
| costgems | Gems the jar costs | int | 15 |

| Preference | Description | Type | Default |
|---|---|---|---|
| jarexists | Does the player own a jar | int | 0 |
| jarvalue | Gold in the jar | int | 3000 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/funkwagnalls/funkwagnalls.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` and the `require_once("common.php")` (a module file must not load it
  here; the game has already loaded it).
- **Enchanting and opening are POSTs.** Both took gold and gems on a GET and trusted the navigation. They are now
  buttons in forms with the game's one-use action token, one token scope for each (`funkwagnalls-enchant`,
  `funkwagnalls-open`). A bare GET of either address, or a form sent twice, changes nothing.
- Each runs in `resurrection_player_mutation()` with the module's preference rows locked and checks again what the
  shop page checked: for a new jar no existing jar, enough gold, enough gems and the level; for opening an existing jar
  and a level below `minlevel`. A press that no longer fits is refused with "Nothing was changed" and a link back.
  The prices are part of the form's token context, so a form from before a price change is refused.
- The gold stored in the jar when it was bought is paid out when it is opened (the jar's own `jarvalue`, not the
  setting as it stands later). Level comparisons are made as whole numbers.
- The village link is shown to every player, as in the original.

## Limits on Resurrection
- The jar holds gold only; it is not part of the bank and nothing else in the game reads it.
- A player who stays at or above `minlevel` cannot open the jar (that is the shop's design).

## Original
The unconverted module and its documentation: [`modules/funkwagnalls.php`](../../modules/funkwagnalls.php),
[`docs/modules/funkwagnalls.md`](../../docs/modules/funkwagnalls.md).
