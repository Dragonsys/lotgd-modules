# Aravis' Talismans

`abc.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A shoppe in the village that sells a one-use Talisman for favor (default 100). A player who holds a Talisman and dies in
a fight (in the forest, or, if `pvp` is on, to another player) is offered "Continue" at the Pool of Darkness instead of
the Shades: the Talisman tries to bring them back. There is a chance (`max`, default 5%) that it malfunctions; either
way the Talisman is used up. A player holds one Talisman at a time.

## Installing on Resurrection
1. Copy `abc.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `abc` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'abc'` to `resurrection_bundled_modules()` and
   `'abc' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| favor | Favor a Talisman costs | int | 100 |
| max | Chance (%) that a Talisman malfunctions | range 0 to 10 | 5 |
| tloss | Turns lost on a Talisman resurrection (not used, see Limits) | range 1 to 10 | 6 |
| pvp | Does a Talisman revive a death by another player | bool | 1 |
| mindk | Dragon kills needed before the shop shows | int | 0 |
| abcloc | Where the shop is (village name) | string, 25 | the village's name |

| Preference | Description | Type | Default |
|---|---|---|---|
| has | Does the player hold a Talisman | bool | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/abc/abc.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`. `abcloc` was a `location` setting, which Resurrection refuses; it
  is now a `string` of 25 characters with the same default and follows a renamed village (the `changesetting` hook).
- **A malfunction no longer strands the player.** The original blocked the village link on the Pool page and added no
  other link, so a failed Talisman left a dead player with no way on. The page now offers "Return to the Shades" and
  "Daily news" after a malfunction.
- **Buying and using are POSTs.** The "Buy a Talisman" link and the Pool's roll happened on a GET. Both are now buttons
  in forms with the game's one-use action token, each with its own token scope (`abc-buy`, `abc-res`). The Pool page
  (the dead player's "Continue") shows a "Let the Talisman try" button; the Talisman is used when it is pressed. A bare
  GET of either address, or a form sent twice, changes nothing.
- The buy and the use run in `resurrection_player_mutation()` with the module's preference rows locked and re-check
  what the page checked: alive or dead, whether a Talisman is held, and the favor (never taken below 0). A press that
  no longer fits (a Talisman bought in a second tab, a player who is alive again) is refused with "Nothing was
  changed".
- **The revive goes through Ramius's ritual.** In Resurrection `newday.php?resurrection=true` is the game's own
  resurrection: it asks for 100 favor and takes them. After a successful roll the module raises the player's favor to
  100 if it was lower, so the ritual always works, and the player ends with `max(0, favor - 100)`, as 1.1.2's new day
  left them. The Talisman's own price is the favor paid at the shop.
- Every `get_module_setting()`/`get_module_pref()`/`set_module_pref()` names the module, and the settings are read as
  whole numbers. The hook's village navigation follows the game's schema names.

## Limits on Resurrection
- `tloss` (turns lost on a revive) is unused, as it was in the original; the game's ritual sets the turns.
- The player needs the Pool's Continue link: if another module's own death page is shown first, the Talisman is not
  offered there. A death inside the Battle Arena module does not use the Talisman (as in the original).
- The revive costs the 100 favor of the ritual on top of the shop's price (see above).

## Original
The unconverted module and its documentation: [`modules/abc.php`](../../modules/abc.php),
[`docs/modules/abc.md`](../../docs/modules/abc.md).
