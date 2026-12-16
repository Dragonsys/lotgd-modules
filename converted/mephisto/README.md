# Mischief and Mayhem, Attorneys-at-Law

`mephisto.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Silverfox

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A law office on Market Street. Mephistopheles, covering for the partners, removes every open bounty on the player's
head for a single gem. It works with Dag Durnick's bounty list: the bounties are rows of Dag's `bounty` table, and the
office closes them the way Dag's own page does (status closed, no winner).

## Installing on Resurrection
1. Copy `mephisto.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mephisto` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mephisto'` to `resurrection_bundled_modules()` and
   `'mephisto' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

The module requires Dag Durnick's module (`dag`, version 1.0 or later), which Resurrection bundles; install and activate
it first.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| mephistoloc | Where the office is (village name) | string, 50 | the village's name |

No preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mephisto/mephisto.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`. `mephistoloc` was a `location` setting, which Resurrection refuses;
  it is now a `string` of 50 characters with the same default and follows a renamed village. The label lost its comma
  (a comma ends a setting's label).
- Declared the requirement on `dag`. The unused `newday` hook and the undeclared `refresh` preference are dropped.
- **Paying is a POST.** The "Pay the fee" link took the gem and closed the bounties on a GET. It is now a button in a form
  with the game's one-use action token (scope `mephisto-pay`). A bare GET, a form sent twice and a forged post change
  nothing.
- **The fee is a real gem.** The original took the gem only when the player had more than 1 gem, so a player with 0 or 1
  gems had every bounty removed for nothing, and it charged a player who had no bounty. Now a player with at least 1 gem
  and at least one open bounty pays exactly 1 gem; a player with no bounty is told there is no fee and sees no button, and
  a player with no gem sees the "You waste my time" text with no button.
- The payment runs in `resurrection_player_mutation()` with the open bounty rows locked, and checks again what the room
  page checked (a gem, an open bounty). Only the player's own open bounties are closed. The result is logged with
  `debuglog`.
- If Dag's `bounty` table is missing the office behaves as if there were no bounty.

## Limits on Resurrection
- Needs the bundled `dag` module (its `bounty` table). Without it the module will not install.
- The office is open to every player; the room itself is not gated by the number of dragon kills.

## Original
The unconverted module and its documentation: [`modules/mephisto.php`](../../modules/mephisto.php),
[`docs/modules/mephisto.md`](../../docs/modules/mephisto.md).
