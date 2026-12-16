# Consolation Prize

`consolation.php` · **Category:** Graveyard · **Version:** 1.0 · **Author:** dying

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A small graveyard extra for dead players who end up with exactly 99 favour with Ramius and no torments left. The
Mausoleum then offers "Ask for a Consolation Prize". Asking tells a short story (a stuffed bunny handed on to the ghost
children), takes all the player's favour (it goes to 0), gives a number of new torments and fills the soul points up
(5 x level + 50). The prize is written to the debug log.

## Installing on Resurrection
1. Copy `consolation.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'consolation'` to `resurrection_bundled_modules()` and
   `'consolation' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| tormentsgiven | Torments the player is given with the prize | range 1-50 | 10 |

There are no preferences.

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing `?>`.
- The hook moved from `ramiusfavors` to `mausoleum` (see Limits). The link "Ask for a Consolation Prize" is under the
  "Ramius Favors" heading of the Mausoleum page and shows only to a dead player with exactly 99 favour and 0 torments.
- **Asking is a POST.** The original's run page paid out on any visit to its address and never checked the 99 favour and
  the 0 torments again, so anyone who knew the address could be given torments and full soul points over and over, with
  any amount of favour (and the favour was set to 0 whatever it was). The link now opens a page with one button, "Ask for
  the Consolation Prize", a form with the game's one-use action token (scope `consolation-ask`). The award runs in
  `resurrection_player_mutation()` and checks again that the player is dead, has exactly 99 favour and has no torments. A
  bare GET, a form sent twice, a form from before the favour or torments changed, a form from before a new day and a
  forged post change nothing. The story is shown on the result page, which leads on to the graveyard.
- The settings title row read `"Consolation Prize Settings, title"` (a space before `title`, so it was a setting named
  that); it is now `...Settings,title`.
- The torments given are cast to an integer and kept at 0 or more.
- A living player, or one who is not eligible, is told Ramius has no prize for them and is shown a way back.

## Limits on Resurrection
- The original's `ramiusfavors` hook never fires in Resurrection (the questions and the resurrection are handled by the
  game's own Ramius pages), so the link is on the Mausoleum page, which fires `mausoleum`.

## Original
The unconverted module and its documentation: [`modules/consolation.php`](../../modules/consolation.php),
[`docs/modules/consolation.md`](../../docs/modules/consolation.md).
