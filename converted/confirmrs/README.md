# Confirm Race and Specialty

`confirmrs.php` · **Category:** RPGSL · **Version:** 2.0.1 · **Author:** RPGSL

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets a character change their mind about the race or the specialty they just picked. At the first new day of a life (a new character,
or a character after a dragon kill) the new day page shows "I don't want this race!" and "I don't want this specialty!" buttons.
A button takes the choice back and sends the player to the matching choice page to pick again. Each choice can be taken back once per life.

## Installing on Resurrection
1. Unzip `confirmrs.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `confirmrs.php` in `modules/`, the `confirmrs/` folder in `modules/` and this README in `docs/confirmrs/`. The
   `confirmrs/` folder holds the original read-me.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `confirmrs` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'confirmrs'` to `resurrection_bundled_modules()` and
   `'confirmrs' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| ra | Allow characters to take back the race they chose on their first new day | 1 |
| sp | Allow characters to take back the specialty they chose on their first new day | 1 |

| Preference | Description | Default |
|---|---|---|
| timesr | Times the character took back the race this life | 0 |
| timess | Times the character took back the specialty this life | 0 |
| pending | Which choices can still be taken back (shown, not for editing) | empty |

## Changes from the original
- Version raised from 1.11 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/confirmrs/confirmrs.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard. The take-back is a POST button with the game's tokens: a link, a reload, a form sent twice, a form from an old page or a form sent after
  the choice changed is refused and changes nothing. The choice is checked again inside the one transaction that takes it back.
- The buttons moved to the new day page (the `newday` hook). In this game the `setrace` and `set-specialty` hooks are told only to the module that owns the chosen race or specialty,
  so this module can no longer print a button on the pages where the choice is made.
- The original had two settings for how many times a choice can be taken back; here each can be taken back once per life, so the "how many times" settings are gone and
  the two on/off settings stay. The counters are cleared at a dragon kill (the original only lowered them by one).
- Taking back a race sets it to the game's "no race" value and the game then asks for the race again, as the original did. The Arachnus charm doubling was kept.
- Only a character on the first day of a life (age 1 or less) is offered a button, so installing the module in a running game does not offer a take-back to existing characters.

## Limits on Resurrection
- Whatever the old race or specialty module did at the choice (its `setrace` or `set-specialty` actions) and at today's new day is not undone; the new choice's own actions run when it is made,
  and its daily effects begin at the next new day.
- The game's specialty page offers only the bundled specialties and its race page the bundled races and the races of active race modules.

## Original
The unconverted module and its documentation: [`classic-lotgd/confirmrs.php`](../../classic-lotgd/confirmrs.php),
[`docs/modules/confirmrs.md`](../../docs/modules/confirmrs.md), and its support folder [`classic-lotgd/confirmrs/`](../../classic-lotgd/confirmrs/).
