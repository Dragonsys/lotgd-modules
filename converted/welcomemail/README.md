# Welcome Mail

`welcomemail.php` · **Category:** Mail · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Sends every newly created character a system mail welcoming them to the game. The subject and the text are admin
settings; the defaults are neutral and fit any server: they welcome the new player, tell them to petition the staff
about game errors or other problems, and point them to the FAQ.

## Installing on Resurrection
1. Unzip `welcomemail.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `welcomemail.php` in `modules/` and this README in `docs/welcomemail/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `welcomemail` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'welcomemail'` to `resurrection_bundled_modules()` and
   `'welcomemail' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| subject | Subject of the welcome mail (text) | Welcome to the realm! |
| body | Text of the welcome mail, colour codes and `` `n `` line breaks allowed (textarea) | `` `$Welcome to the realm!`n`n`jAfter your first few clicks and the welcome message, here are a few things you might want to know:`n`n`4* Petition the staff if you find game errors, odd codes or any other problem.`n`j* Read the FAQ for answers to the most common questions.`n`n`2Enjoy playing!`n`kThe Staff `` |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/welcomemail/welcomemail.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The mail subject and text are now admin settings (`subject`, a `text` setting, and `body`, a `textarea`) instead of
  text hard-coded for Shinobi Legends. The defaults are neutral English: no Shinobi Legends name, wiki address or
  "Call for Moderators" button (doc Notes). The mail is still sent from the `process-create` hook as a system mail
  (sender 0), and both texts still go through `translate_mail()`, so they can be translated with the translation tool.
- The recipient is read as `(int)($args['acctid'] ?? 0)`. If the game refuses the mail (`systemmail()` throws a
  `DomainException` for an invalid recipient or text), the failure is written to the PHP error log and the sign-up
  page goes on: the account is already made at that point, and a failed welcome mail should not show an error page.

## Limits on Resurrection
- A `textarea` setting holds at most 4096 bytes, and the subject at most 255 characters.
- The mail is sent in the server's default language (`translate_mail()` with recipient 0), as in the original.
- No mail is sent for accounts made other ways than the sign-up page (the `process-create` hook fires only there).

## Original
The unconverted module and its documentation: [`classic-lotgd/welcomemail.php`](../../classic-lotgd/welcomemail.php),
[`docs/modules/welcomemail.md`](../../docs/modules/welcomemail.md).
