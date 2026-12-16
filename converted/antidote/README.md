# Gypsy Addon - Poison Healing

`antidote.php` · **Category:** Gypsy · **Version:** 2.0.1 · **Author:** Seekey - Name Settings Idea by Iori

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
When a player who has a poison buff visits the Gypsy's tent, the tent offers an antidote for gems and gold. Buying it
removes the poison buff and sets the player's hitpoints to at least their maximum.

## Installing on Resurrection
1. Copy `antidote.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `antidote` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'antidote'` to `resurrection_bundled_modules()` and
   `'antidote' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| costgems | Gems the antidote costs | int | 3 |
| costgold | Gold the antidote costs | int | 300 |
| buffname | The key of the bad buff (the first word given to `apply_buff`); several keys separated by semicolons | text | poisonbuff |

No preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/antidote/antidote.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`. The `buffname` label lost its commas (a comma ends a setting's label)
  and now says that several keys may be given, separated by semicolons; the antidote cures every listed buff the player
  has, for one price.
- **Buying is a POST.** The "Agreed" link took the price on a GET. It is now a button in a form with the game's one-use
  action token (scope `antidote-agree`), whose context holds the prices and the poisons the player has. A bare GET, a
  form sent twice, a form after the poison is gone or the price changed, and a forged post take nothing.
- The sale runs in `resurrection_player_mutation()` and checks again that the player has a listed buff, the gems and the
  gold. The gems and gold can never go below 0. The sale is logged with `debuglog`.
- The hitpoints are set to the maximum only when below it; a player above their maximum keeps what they have.
- A player without a poison who opens the page is told so and is not charged.

## Limits on Resurrection
- **Which buff it cures.** The default key `poisonbuff` is the one the converted Pit of Doom module (`pitofdoom`) applies
  ("Poison Spike"), so with that module the default works. The converted Clinic applies `poisonivy` ("Poison Ivy", which
  the clinic cures with its own ingredients) and the converted Clown Chest applies `poison` ("Poisonous Cloud"); to cure
  those here, set `buffname` to `poisonbuff;poisonivy;poison`. With none of those modules there is nothing to cure and
  the Gypsy's tent never shows the antidote.
- The tent's link appears only while the player has a listed buff.

## Original
The unconverted module and its documentation: [`modules/antidote.php`](../../modules/antidote.php),
[`docs/modules/antidote.md`](../../docs/modules/antidote.md).
