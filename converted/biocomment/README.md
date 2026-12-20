# Bio Commentary

`biocomment.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Sneakabout

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a private notes box under every character's bio. Only staff who may moderate comments, and whose own
`canaddcomments` preference is switched on, see the box, read the notes and add new ones; ordinary players and other
staff see nothing. Typically used by staff to keep notes about a player. The notes are kept in the game's commentary
table under the section `pet-bio-<account id>`.

## Installing on Resurrection
1. Unzip `biocomment.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `biocomment.php` in `modules/` and this README in `docs/biocomment/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `biocomment` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'biocomment'` to `resurrection_bundled_modules()` and
   `'biocomment' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. Then open Accounts, edit a staff member's
   preferences for this module and set "Can this person add comments?" to Yes.

## Settings
None.

| Preference (per player) | Description | Default |
|---|---|---|
| canaddcomments | Can this person add comments? (the viewer's preference) | No |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/biocomment/biocomment.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- The notes box is now shown only to a signed-in account that has the comment moderation staff flag as well as the
  preference. The original showed it to anyone whose preference was on, so a preference set by mistake on an ordinary
  player's account would have opened the staff notes to that player.
- The 1.0 to 1.1 upgrade step (it renamed old `pet-bio-<login>` sections to `pet-bio-<account id>`) is removed. On
  Resurrection every install is fresh, so there is no 1.0 data to convert, and its SQL built text with values in it.
- New: when a character is deleted (by hand, by the game's own expiry or by Character Cleanup) the module's
  `delete_character` hook removes that character's notes section. The original left them behind.
- The box is drawn with the game's own comment display, which already refuses a post for a section the page did not
  draw first, so a forged post from a player who may not see the box stores nothing.

## Limits on Resurrection
- A staff member without the comment moderation flag cannot use the box even with the preference on (by design, see
  above).

## Original
The unconverted module and its documentation: [`classic-lotgd/biocomment.php`](../../classic-lotgd/biocomment.php),
[`docs/modules/biocomment.md`](../../docs/modules/biocomment.md).
