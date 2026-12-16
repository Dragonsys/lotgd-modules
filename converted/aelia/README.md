# Aelia's Gem Shop

`aelia.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Aelia, minor update by Iori

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A shop in the village where a player pays gems for donation (Lodge) points: 10 or 100 points at a time, at a rate of
`rate` gems a point. A player can buy at most `allowed` points in each dragon kill; the count starts again at every
dragon kill. The points are added to the player's donation total and are spent in the Hunter's Lodge like any other.

## Installing on Resurrection
1. Copy `aelia.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `aelia` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'aelia'` to `resurrection_bundled_modules()` and
   `'aelia' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| aelialoc | Where the shop is (village name) | string, 25 | the village's name |
| allowed | Donation points a player may buy per dragon kill | int | 200 |
| rate | Gems per donation point | int, 1 to 1000 | 2 |

| Preference | Description | Type | Default |
|---|---|---|---|
| thisdk | Points bought this dragon kill | int | 0 |
| totalbought | Points bought from the shop in all | int | 0 |

## Changes from the original
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/aelia/aelia.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- `aelialoc` had the type `location`, which Resurrection refuses (the settings page could not be saved); it is now a
  `string` of 25 characters with the same default. Like the original, the shop does not follow a renamed village: set
  `aelialoc` by hand after renaming.
- `rate` is bounded 1 to 1000 on the settings page, and the shop also never charges less than 1 gem a point: a stored
  rate of 0 (or less) would have sold donation points for nothing.
- **Buying is a POST.** The "Pay N Gems" links are now two buttons, each in its own form with the game's one-use action
  token and its own token scope (`aelia-10`, `aelia-100`: the game keeps one token per scope, so two buttons in one
  scope would cancel each other). Only 10 and 100 are accepted; any other amount just shows the shop. A bare GET of the
  buy address, or a form sent twice, buys nothing.
- The purchase runs in `resurrection_player_mutation()` with the module's preference rows locked: the gems taken, the
  donation points added and the counts happen together or not at all. The per-dragon-kill limit and the gem price are
  checked again when the form is sent (a second tab or a changed rate cannot slip past the page's check). A player
  without enough gems gets Aelia's refusal and nothing is taken; the gems can never go below 0.
- The purchase is written to the debug log ("spent N gems to buy M donation points").
- The `dragonkill` hook now names the module when it clears `thisdk`.
- Every `get_module_setting()`/`get_module_pref()`/`set_module_pref()` names the module, and the settings and
  preferences are read as whole numbers.

## Limits on Resurrection
- The shop adds to `donation` directly, as the original did, so the staff `donation` hook is not run for these points.
- The shop does not follow a village rename (the original has no rename hook); change `aelialoc` by hand.

## Original
The unconverted module and its documentation: [`modules/aelia.php`](../../modules/aelia.php),
[`docs/modules/aelia.md`](../../docs/modules/aelia.md).
