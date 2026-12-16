# Grave Speak

`gravespeak.php` · **Category:** Graveyard · **Version:** 1.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets a dead player buy, for favour, a pass to read and post in a village chat from the Shades ("speaks from beyond").
The Mausoleum offers "Access Mortal Realm (N Favor)" when the player has at least that much favour. With a pass the
Shades show "Speak to the Living" under Places, which opens the village's chat (25 lines). With the `take` setting on the
pass is used up by one visit. The pass is gone at the next new day either way.

## Installing on Resurrection
1. Copy `gravespeak.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gravespeak` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gravespeak'` to `resurrection_bundled_modules()` and
   `'gravespeak' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Favour the pass costs | int | 30 |
| take | The pass is taken away after one visit to the chat | bool | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| access | The player has a pass | bool | 0 |
| visit | The player is in the middle of the visit that used the pass up (new) | bool | 0 |

## Changes from the original
- Version raised from 0.9 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gravespeak/gravespeak.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard and dropped the closing `?>`.
- The hook moved from `ramiusfavors` to `mausoleum` (see Limits).
- **The purchase is a POST.** The original's purchase page took the favour on any visit, without checking that the player
  had it (a direct address, or a player short of the cost, could push the favour below 0, which strict MariaDB refuses),
  and a negative cost setting paid favour instead. The link now opens an offer with one button, "Pay N favour", a form
  with the game's one-use action token (scope `gravespeak-purchase`). The sale runs in
  `resurrection_player_mutation()` with the module's preference row locked and checks again that the player has no pass
  and has the favour. A bare GET, a form sent twice, a form from before a new day and a forged post change nothing.
- The cost is clamped at 0 (the offer and the sale).
- **Reading and posting need a pass.** The original never checked the pass on the chat pages, and took comments from
  anyone who knew the address, so the pass limited nothing; and with `take` on it removed the pass on the first look. The
  module now checks the pass before it looks at a comment post and before it shows the chat. With `take` on, the first
  look is itself a POST ("Use the pass", scope `gravespeak-enter`): it takes the pass (access to 0) and starts the visit
  (the new `visit` preference, 1), so the comment form of that visit and its posts work, and the visit ends when the
  player is back in the Shades or the graveyard (hooks `shades` and `graveyard`) or at the new day. A pass-form sent
  again after the visit shows only "no pass".
- The chat's section name comes only from the list the Cities module gives (checked against the list and the
  `[A-Za-z0-9_-]{1,20}` pattern the game's chat accepts); without the Cities module the main village's chat
  (`village`) is shown, as the original did.
- A living player who finds the address is turned away.
- Every preference and setting call names the module; the cost label lost its formatting codes.

## Limits on Resurrection
- The original's `ramiusfavors` hook never fires in Resurrection, so the purchase is on the Mausoleum page, which fires
  `mausoleum`.
- The Cities module does not exist in Resurrection, so the choice of village is never offered: the chat shown is the main
  village's. The code for it stays for a game that has the module.

## Original
The unconverted module and its documentation: [`modules/gravespeak.php`](../../modules/gravespeak.php),
[`docs/modules/gravespeak.md`](../../docs/modules/gravespeak.md).
