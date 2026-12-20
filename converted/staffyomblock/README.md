# Staff YOM Block

`staffyomblock.php` · **Category:** Mail · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Stops ordinary players from sending a message ("YOM") to the staff accounts named in a setting. A player who tries gets
a refusal that tells them to use the petition instead, and keeps the text they wrote. Staff can still write to anyone,
and anyone can write to everybody who is not listed.

## Installing on Resurrection
1. Unzip `staffyomblock.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `staffyomblock.php` in `modules/` and this README in `docs/staffyomblock/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `staffyomblock` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'staffyomblock'` to `resurrection_bundled_modules()` and
   `'staffyomblock' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| staff | Account numbers of the accounts nobody but staff may mail, separated by commas (empty = nobody is protected) | empty |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/staffyomblock/staffyomblock.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- The default list was the number of one account of another server (a Shinobi game); the default is now empty, so the
  module blocks nothing until the administrator enters account numbers. Entries that are not whole positive numbers are
  ignored.
- The original stopped the message from the `mailfunctions` hook. On Resurrection the mail page sends the message before
  that hook is called, so the hook could never block anything. The module now acts from the `everyhit-loggedin` hook,
  which runs first: on a send of the mail page by a sender who is not staff, to a login whose account is on the list, it
  answers with the game's refusal page (403) and nothing is stored. The recipient is looked up with a bound query on the
  exact login, so typing the name with other letters does not get round it, and an answer (reply) to a staff message is
  blocked too.
- Who counts as staff: the game's own meaning, an account with any staff flag, not counting the flags the game leaves out
  of the Grotto (never expire, debug output, view source, infinite days) or the ones any account may set on itself. The
  original called an account staff when it held some flag but neither the never-expire flag nor the Grotto flag.
- The refusal keeps the subject and the message text (escaped) so the player can copy them into a petition, and has a
  link back to the mail page.
- The empty `_run` function and the forced-navigation hook of the original are gone.
- The module's name was misspelled in the original ("Staff YOM Blcok"); it reads "Staff YOM Block".

## Limits on Resurrection
- Only the mail page's send is covered (the same message sent in any other way by another module is not).
- A player can still reach staff through the petition, as intended.

## Original
The unconverted module and its documentation: [`classic-lotgd/staffyomblock.php`](../../classic-lotgd/staffyomblock.php),
[`docs/modules/staffyomblock.md`](../../docs/modules/staffyomblock.md).
