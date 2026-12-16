# Ramius' Crystals

`ramcry.php` · **Category:** Graveyard · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A gem-for-favour exchange. A dead player (from the Mausoleum) or, if the `living` setting is on, a living player (from
the market street of one village) can give Ramius a gem and receive a random amount of favour, a limited number of
times a day. With the `take` setting on, each trade also costs forest fights (the living) or torments (the dead).

## Installing on Resurrection
1. Copy `ramcry.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `ramcry` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'ramcry'` to `resurrection_bundled_modules()` and
   `'ramcry' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| take | Take torments/turns in exchange for favour | bool | 0 |
| amnt | How many torments/turns (only if the above is on) | int | 1 |
| max | How many gems can be given daily | int | 3 |
| range | The two numbers the favour is chosen between, written `x-x` | string, 10 | 5-20 |
| living | Does the shop exist in the living realm | bool | 0 |
| where | The village it is in, if the above is on | string, 50 | the main village's name |

| Preference | Description | Type | Default |
|---|---|---|---|
| times | Gems given today | int | 0 |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ramcry/ramcry.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`. Every setting and preference call names the module.
- The hook moved from `ramiusfavors` to `mausoleum` (see Limits).
- **The trade is a POST.** The original's "Give Gem" was a link (`d=yes`) that did the trade on a GET, and the exchange
  checked the gem count and the daily limit only on the entry page, so a direct address traded as often as it was
  loaded, with no gem and past the limit. "Give Gem" is now a button of a form with the game's one-use action token (scope
  `ramcry-give`), run in `resurrection_player_mutation()` with the module's preference row locked, and it checks again that
  the player has a gem and has traded fewer than `max` times. A bare GET of the address only shows the offer; a form sent
  twice, one from before the gems, the favour or the daily count changed, one from before a new day and a forged post
  change nothing. "Don't Give Gem" is still a link that only walks away.
- With `take` on, the original could take turns or torments below 0 (an error on strict MariaDB); only what the player has
  is taken now.
- **The settings.** `range` was declared `int|5-20` (an `int` cannot hold that); it is now `string,10`. It is read as two
  whole numbers (low first, high first or the same) and falls back to 5-20 when it is not that, and the original's
  `debug()` line is gone. `where` was the type `location`, which the settings page cannot save; it is now `string,50`.
  The note line about the x-x formula and the `<br>` and colour codes in the labels were taken out. `amnt` and `max` are
  clamped at 0.
- The village link's heading and schema read `$args['marketnav']` with a fallback; the `changesetting` hook reads its
  arguments with defaults.

## Limits on Resurrection
- The original's `ramiusfavors` hook never fires in Resurrection, so the dead player's link is on the Mausoleum page, which
  fires `mausoleum`.

## Original
The unconverted module and its documentation: [`modules/ramcry.php`](../../modules/ramcry.php),
[`docs/modules/ramcry.md`](../../docs/modules/ramcry.md).
