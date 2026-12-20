# Mute Moderation

`mutemod.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Sneakabout

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets staff with comment-editing rights mute a player from the commentary, either permanently or for a number of game
days, from the player's bio. A temporary mute lasts one day, each "Extend" adds a day, and the count drops by one on
each of the player's new days (not on a resurrection). A muted player who tries to post is shown a message saying so.
The module fires `mute` and `tempmute` hooks so other modules can log the action.

## Installing on Resurrection
1. Unzip `mutemod.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `mutemod.php`
   in `modules/` and this README in `docs/mutemod/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mutemod` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mutemod'` to `resurrection_bundled_modules()` and
   `'mutemod' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

| Preference | Description | Type | Default |
|---|---|---|---|
| muted | Is this person muted? | bool | 0 |
| tempmute | For how many days is the player muted for? | int | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mutemod/mutemod.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- The mute actions were GET links on `bio.php` (`&op=mute` and so on) that changed preferences from the `bioinfo`
  hook. They are now POST buttons, shown in the bio under "Mute Player Options", that post to the module's own page
  (`runmodule.php?module=mutemod&op=...&id=...`) with a one-use action token. That page checks `SU_EDIT_COMMENTS`
  itself (the original had no permission check of its own), applies the action, shows the same message and offers
  "Return to the bio". A GET of that page, or an unknown action, is refused with `resurrection_refuse_page()`.
- Because of that, the links moved from the nav column into the bio text as buttons, and the action's message now
  shows on its own page rather than in the bio (the extra page that version 1.1 had removed is back).
- The `biocomment` refresh check is gone with the old GET handling (Resurrection has no `biocomment` module).
- The `ret` value and account id are checked (`is_string()`, `(int)`) before they go into a link.
- The `tempmute` preference is cast to an integer wherever it is counted or compared; `$args['resurrection']` and
  `$args['acctid']` are read with `??`.
- Replaced a Windows-1252 apostrophe ("player's") with a plain one, so the file is valid UTF-8.
- Each mute button has its own token scope (`mutemod-<action>`). With one shared scope, the bio's second button replaced
  the first one's token, so "Mute player" always came back as an expired action.

## Limits on Resurrection
- The `mute` and `tempmute` hooks are fired as before, but no Resurrection module listens to them.
- Un-mute still fires no hook (as in the original).

## Original
The unconverted module and its documentation: [`classic-lotgd/mutemod.php`](../../classic-lotgd/mutemod.php),
[`docs/modules/mutemod.md`](../../docs/modules/mutemod.md).
