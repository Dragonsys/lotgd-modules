# Mount Summoning

`mountsummon.php` · **Category:** Forest · **Version:** 2.0 · **Author:** Oliver Brendel

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Lets players switch their mount's combat buff off and on for free at the healer, for those who want to fight
without their mount's help. The healer's page (shown with potions only when the player is wounded, which the author
says is deliberate) offers "Unsummon your mount" or "Summon your mount" when the player has a mount buff, with a line
saying the service is free. Unsummon suspends the `mount` buff; Summon unsuspends it, keeping its remaining rounds.

## Installing on Resurrection
1. Copy `mountsummon.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'mountsummon'` to `resurrection_bundled_modules()` and
   `'mountsummon' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **The switch is now a POST.** The original's "Special Services" nav link changed the buff on a GET. The healer's
  page now shows a "Summon / Unsummon your mount" button under the service line, a form with a one-use action token
  (`resurrection_content_form()`); the module page checks it (`resurrection_consume_action()`), makes the change in
  `resurrection_player_mutation()` and refuses a stale or wrong request with `resurrection_refuse_page()` and a link
  back to the healer. A GET of the module page changes nothing.
- The switch is refused if the player has no mount buff or it is already in the state asked for (the original's
  `suspend_buff_by_name()` read the missing buff's key, which throws on PHP 8).
- `$session['bufflist']['mount']['suspended']` is read with `!empty()` (a mount buff without the key would throw).
- `op` is checked to be `0` or `1` (in the original a missing `op` matched `case 0` and unsummoned the mount).

## Limits on Resurrection
- The `potion` hook fires only while the player is wounded, as in 1.1.2.
- A suspended mount buff is replaced at the next new day by the game's fresh mount buff, as in 1.1.2.

## Original
The unconverted module and its documentation: [`modules/mountsummon.php`](../../modules/mountsummon.php),
[`docs/modules/mountsummon.md`](../../docs/modules/mountsummon.md).
