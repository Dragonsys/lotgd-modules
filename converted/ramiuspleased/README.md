# Ramius is Pleased

`ramiuspleased.php` · **Category:** Graveyard · **Version:** 2.0.1 · **Author:** CortalUX

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
An admin-switchable "Ramius is pleased" mode. While the `pleased` setting is on, every third forest death on the server
makes Ramius offer a resurrection to the next dead player who enters the Mausoleum (a news line says so). The offer
leads to the game's own resurrection ritual, with the favour short of the 100 it asks made up by Ramius. With the
`favor` setting on as well, every torment a dead player wins in the graveyard (while the count is below 3) earns the
same favour a second time, and the extra favour is taken back at the next new day.

## Installing on Resurrection
1. Copy `ramiuspleased.php` (and the `ramiuspleased/` folder, which holds only the original `readme.txt`) into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `ramiuspleased` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'ramiuspleased'` to `resurrection_bundled_modules()` and
   `'ramiuspleased' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| pleased | Is Ramius pleased? | bool | 0 |
| favor | Allow increase of favour? | bool | 0 |
| count | Count so far (forest deaths, server-wide) | int | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| ttoday | Times today (torments that earned extra favour) | int | 0 |
| bonus | Favour Ramius added today, taken back at the new day (new) | int | 0 |
| owed | Favour Ramius lent for a resurrection, taken back at the new day if it was not used (new) | int | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ramiuspleased/ramiuspleased.zip>). Nothing else changed from the tested 2.0.
- The file began with the short open tag `<?`, which a modern PHP prints as text; it is now `<?php`, with the entry
  guard, and the closing `?>` is dropped.
- **The favour doubling is closed.** The original doubled the player's whole favour after every won torment
  (`footer-graveyard`, from the globals `$victory` and `$op`, which Resurrection no longer has, and `$op==0`
  which is false for an empty string in PHP 8), so favour grew 2, 4, 8 and more, enough to buy anything before the new
  day undid it. The hook is now `battle-victory` (the graveyard torment's own win, `type` `graveyard`) and adds only
  what the torment itself gave, a second time, once per win. The added amount is kept in the new `bonus` preference
  and taken back at the next new day (never below 0).
- **The mausoleum no longer locks everyone out.** The original redirected every dead player who entered the Mausoleum to
  the resurrection page while the count was 3 or more, with no check of who they were. The Mausoleum now shows the offer
  ("Be resurrected by a pleased Ramius") only to a dead player who is free to take it (the count is 3 or more, no fight
  or event open, the day's new day taken), and the dead can still use the rest of the Mausoleum, the Shades and the
  graveyard.
- **Taking the offer is a POST.** The original's page reset the count, posted the news and offered "Continue" to anyone
  (even a living player) on any visit, so the news could be repeated at will and the count reset by anyone. It is now a
  form with the game's one-use action token (scope `ramiuspleased-resurrect`) that runs in
  `resurrection_player_mutation(), takes the count under a lock, checks again that the player is dead and the count is
  3 or more, and resets it to 0. A bare GET, a form sent twice (only one player takes the offer), a form from before the
  count changed or a new day and a forged post change nothing.
- **The resurrection is the game's ritual, with the missing favour lent.** "Continue" goes to
  `newday.php?resurrection=true`, which costs 100 favour and refuses a player with less. The module makes the favour up
  to 100 when the player has less (the amount lent is the `owed` preference) and does not touch the favour while the
  ritual runs. A player who does not go through with it has the loan taken back at the next new day.
- The count only goes up on a forest defeat (as the original) and stops at 3, and the news line is posted once, when the
  count reaches 3 (the original posted it again on every later death).
- `ttoday` now counts only the torments that earned extra favour, and the new day resets it with the bonus.

## Limits on Resurrection
- The ritual is the game's and always asks 100 favour: a player with 100 or more spends it as usual; only the favour short
  of 100 is made up by Ramius. A free resurrection is not possible inside the game's ritual.
- The `count` setting is part of the context of the new-day and resurrection forms, so a forest death elsewhere between
  a player opening the ritual page and pressing its button makes the game refuse the press once ("that action has
  expired"); pressing the button of the page that opens again works.

## Original
The unconverted module and its documentation: [`modules/ramiuspleased.php`](../../modules/ramiuspleased.php),
its support folder [`modules/ramiuspleased/`](../../modules/ramiuspleased/),
[`docs/modules/ramiuspleased.md`](../../docs/modules/ramiuspleased.md).
