# Mail Rejecters Notice

`mailrejecters.php` · **Category:** Mail · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows an admin-written text on the character creation form, under the account fields. It was used to warn new
players about mail providers that reject or hide the game's mail. The text is a setting; its default is a neutral
warning that fits any server. Colour codes work, and line breaks in the text are kept.

## Installing on Resurrection
1. Copy `mailrejecters.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mailrejecters` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mailrejecters'` to `resurrection_bundled_modules()` and
   `'mailrejecters' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| text | Text to show on the character creation form, colour codes allowed (textarea) | `` `2Some mail providers reject mail from game servers or move it to the spam folder. Please use an address whose mail you can read and check your spam folder for mail from this game.`0 `` |

No player preferences.

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mailrejecters/mailrejecters.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The module name "mailrejecters" is now "Mail Rejecters Notice", and the settings title is "Mail Rejecters Notice -
  Settings" (it said "Preferences").
- The text setting had no default (it was filled in by hand on Shinobi Legends); it now has the neutral English
  default above, with nothing specific to Shinobi Legends.
- Removed the global `define("OVERRIDE_FORCED_NAV",true)` at the top of the file and the `override_forced_nav` entry
  (doc Notes): the module has no page of its own, and defining the constant whenever the file loads would be a fatal
  "constant already defined" warning on `runmodule.php`, which defines it itself.
- The hook handler answers `create-form` by name (it printed its text for any hook) and reads its setting with the
  module named. An empty text prints nothing (the original printed an empty line).
- The text is printed with a line break before and after it, so it does not run into the form's Female/Male choice.
  Every line break in the text (CR, LF or both) becomes a game line break; the original turned only CR into one.
- The text still goes through `output_notl()`, which escapes any HTML in it and turns colour codes into the game's
  classes.

## Limits on Resurrection
- A `textarea` setting holds at most 4096 bytes.
- The `create-form` hook fires on Resurrection's sign-up form (`create.php`, inside the form, after the Female/Male
  choice), so the text sits inside the form, above the "Create your character" button. It shows only with the form
  itself: not on the page a refused sign-up returns, not while account creation is turned off, and not for accounts
  made any other way.

## Original
The unconverted module and its documentation: [`classic-lotgd/mailrejecters.php`](../../classic-lotgd/mailrejecters.php),
[`docs/modules/mailrejecters.md`](../../docs/modules/mailrejecters.md).
