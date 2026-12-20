# Petition Antispam

`petition_antispam.php` · **Category:** Administrative · **Version:** 1.0.1 · **Author:** MarcTheSlayer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds an anti-spam step to the Petition for Help form. The form shows a random code and a box; the petition is sent only
when the code is typed correctly, so a bot that fills in the form blindly is cancelled. The module also cancels a
petition whose text holds a word or phrase from a list the administrator keeps (in a setting, in a text file, or both),
and refuses the same form being posted twice (the browser's back button). Signed-in players are not asked for the code
unless the administrator turns that on.

## Installing on Resurrection
1. Unzip `petition_antispam.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `petition_antispam.php` in `modules/` and this README in `docs/petition_antispam/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `petition_antispam` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'petition_antispam'` to `resurrection_bundled_modules()` and
   `'petition_antispam' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| length | Length of the code, 4 to 64 characters | 20 |
| playerspam | Signed-in players must also enter the code | No |
| spamfile | A text file of spam words, one per line, inside the game's folder (for example `./modules/spamwords.txt`) | empty |
| spamwords | Words or phrases to block, separated by commas or line breaks | empty |

## Changes from the original
- Version raised from 0.0.1 to 1.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/petition_antispam/petition_antispam.zip>). Nothing else changed from the tested 1.0.0.
- Added the entry guard and the `module_addhook` calls use the current names only.
- The petition page of the game keeps only the character name, e-mail, text and abuse fields of the form, and drops every
  other field before the `addpetition` hook. The original read the typed code from that dropped data, so on Resurrection
  every petition was cancelled. The module now reads the code from the posted form itself, as a text and nothing else
  (a list or a missing field cancels the petition, no error).
- The code is made with the game's `e_rand()` (not `rand()`), and the box has a label, a length limit and no
  autocomplete. The form has no inline style, as the game's content policy requires.
- The code is kept in a field of the session of its own (`$session['petition_antispam']`), not in the player's
  preferences, which the game saves to the database. A visitor who is not signed in has no session, so the module asks
  for one to be kept (`resurrection_session_keep()`).
- The code is compared with `hash_equals()` after trimming spaces; a code of the form shown earlier than the last one is
  refused; a petition with no code in the session (no form was shown) is cancelled.
- The length setting is bounded to 4 to 64 (the settings page refuses other numbers, and a stored value outside the range
  is held to it; 0 or text means 20). The install-time message is gone.
- The word list: an empty entry (a trailing comma or a blank line) no longer matches every petition. The word shown in
  the cancel message has colour and format characters removed. The text list may be written one word per line as well as
  with commas; the match is case-sensitive, as before.
- The word file: only a regular file inside the game's folder is read (a path outside it, a folder, a missing file or a
  file over 1 MB is ignored). The original read any path the administrator typed.
- Setting texts: the colour codes were removed from the author and the notes; the `textarearesizeable` type, which the
  game does not have, is a plain text area.

## Limits on Resurrection
- The game's own petition page already protects against bots: a signed one-use form token tied to the visitor's cookie, a
  daily limit of petitions from one network or author (staff are exempt), and field length limits. This module adds the
  typed code and the word lists on top; it does not replace them. The game's own limit still applies (the game itself
  refuses a fifth petition of a day from one network).
- It works with the module "Spam blocker - petition.php" (`petitionspam_blocker`) turned on as well: they use different
  field names and different session data.
- Words are matched as plain text anywhere in the petition (a short word also matches inside longer ones).

## Original
The unconverted module and its documentation: [`classic-lotgd/petition_antispam.php`](../../classic-lotgd/petition_antispam.php),
[`docs/modules/petition_antispam.md`](../../docs/modules/petition_antispam.md).
