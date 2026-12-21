# Spam blocker - petition.php

`petitionspam_blocker.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds two hidden fields to the Petition for Help form. One must come back with the value it was given, and the other must
not come back at all. A person's browser does this by itself; a bot that fills in every field it finds does not, and its
petition is cancelled with a message that tells a real person to try another browser.

## Installing on Resurrection
1. Unzip `petitionspam_blocker.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `petitionspam_blocker.php` in `modules/` and this README in `docs/petitionspam_blocker/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `petitionspam_blocker` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'petitionspam_blocker'` to `resurrection_bundled_modules()` and
   `'petitionspam_blocker' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| hidden_reqname | Name of the field that must come back (letters and digits, 8 to 64) | empty: a random one is made and kept |
| hidden_reqvalue | Value that field must come back with | empty: a random one is made and kept |
| hidden_noname | Name of the field that must not come back | empty: a random one is made and kept |
| hidden_novalue | Value shown in that field | empty: a random one is made and kept |
| spambottext | The text shown when a petition is cancelled | the original's message |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/petitionspam_blocker/petitionspam_blocker.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- The four field settings had a default drawn with `rand()` each time the module information was read, so the form and the
  check could disagree. They now start empty; the first time the form is shown the module makes a value from
  `random_bytes()` for each and stores it. A value that is not 8 to 64 letters and digits (a name or value of the
  original, or one typed in) is replaced the same way, and the required and the forbidden name are always different.
- The petition page of the game drops every form field it does not know before the `addpetition` hook, so the original
  check (it read the fields from that dropped data) cancelled every petition. The module reads the posted form itself,
  compares the required value with `hash_equals()`, and treats a list instead of text as a failed check.
- The hidden fields were hidden with an inline style, which the game's content policy refuses. They are now in a block
  with the `hidden` attribute, in a random order, and the forbidden one is `disabled`, so a browser does not send it. A
  bot that sends it anyway is cancelled.
- The fields have `tabindex="-1"` and `autocomplete="off"`, and the note text is escaped.

## Limits on Resurrection
- The game's own petition page already has a signed one-use form token tied to the visitor's cookie, a daily limit of petitions
  from one network or author (staff are exempt), and field limits. This module is an extra layer.
- It can run together with "Petition Antispam" (`petition_antispam`); they use different field names and keep nothing in
  common.
- A person who browses with the page's `hidden` attribute ignored sees the note and the fields (as in the original); they
  are told not to change them.

## Original
The unconverted module and its documentation: [`classic-lotgd/petitionspam_blocker.php`](../../classic-lotgd/petitionspam_blocker.php),
[`docs/modules/petitionspam_blocker.md`](../../docs/modules/petitionspam_blocker.md).
