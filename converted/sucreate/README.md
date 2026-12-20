# Superuser: Create a Character from the Grotto

`sucreate.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Catscradler

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets staff with the user-editing flag open the game's own character creation page while signed in and create
accounts for other people. On that page it shows the staff navigation instead of the Login link, and after a
character is made it says "Character has been created" (and that a confirmation mail was sent, if the game requires
one) with a "Create Another Character" link. For visitors who are not signed in the creation page is unchanged. It was
meant for invite-only games, together with `nocreate` from the same archive.

## Installing on Resurrection
1. Unzip `sucreate.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `sucreate.php` in `modules/`, the `sucreate/` folder in `modules/` and this README in `docs/sucreate/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `sucreate` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'sucreate'` to `resurrection_bundled_modules()` and
   `'sucreate' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/sucreate/sucreate.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- `$session['loggedin']` is read with `empty()` so a missing key cannot raise a warning.
- **Behaviour change (bug fix):** the `SU_EDIT_USERS` check had no braces, so it guarded only the "Actions" heading and
  every staff member who could reach the staff pages got the "Create New Character" link. The braces are added, so
  only staff with the user-editing flag see it, as the module's readme says ("User Editors").
- The posted email shown in the confirmation note is cast to a string.
- `sucreate/readme.txt` is copied unchanged.

## Limits on Resurrection
- The link appears in the staff shell's "Module editors" list (Resurrection shows `superuser` hook links there), not
  under an "Actions" heading.
- Resurrection's creation page enforces its own rules for every account made: passwords of 12 to 72 bytes, the name
  and email checks, and the sign-up limit per address (`signup_hourly` per hour). Staff creating many accounts from
  one address will hit that limit and must wait.
- If the game's "Allow creation of new characters" setting is off, this module cannot create accounts either (as in
  1.1.2). The companion `nocreate` module is a separate module and is not converted here.
- With `requirevalidemail` on, Resurrection's own "Check your inbox" text is hidden by this module (as the original hid
  1.1.2's); the confirmation mail is still sent.

## Original
The unconverted module and its documentation: [`classic-lotgd/sucreate.php`](../../classic-lotgd/sucreate.php),
[`classic-lotgd/sucreate/`](../../classic-lotgd/sucreate/), [`docs/modules/sucreate.md`](../../docs/modules/sucreate.md).
