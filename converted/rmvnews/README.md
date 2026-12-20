# Remove News

`rmvnews.php` · **Category:** Administrative · **Version:** 1.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Remove News" link to the biography page for staff who may edit users. The page names the character and how many
news entries it has, asks first, and then deletes every news entry of that character. The deletion is written to the
game log.

## Installing on Resurrection
1. Unzip `rmvnews.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `rmvnews.php`
   in `modules/` and this README in `docs/rmvnews/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `rmvnews` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'rmvnews'` to `resurrection_bundled_modules()` and
   `'rmvnews' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.11 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rmvnews/rmvnews.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard and removed the closing `?>`.
- The original deleted from a plain link, with the account number from the address pasted into the SQL, and the page
  itself never checked who opened it (only the link was hidden). Now the page checks the staff flag itself (users who may
  not edit users get the game's refusal), the number must be a whole number of an existing account, and the SQL uses a
  bound value.
- The deletion is a form button (POST) with the game's one-use action token, followed by the game's own question ("Remove
  all news of this character?", with the count). The answer is tied to the count shown: if a news entry arrived between
  the question and the answer, the answer is refused and nothing is deleted. A repeated or forged post deletes nothing.
- A character with no news entries gets a note and no button.
- The link uses the account number the game gives the bio hook (`$args['acctid']`), not a global the original read.
- The page uses the staff navigation (Grotto) and a "Return to the Biography" link instead of the village link; the
  `debug()` call that printed the SQL is gone, and a line in the game log (category "news removal") records who removed
  how many entries of which account.
- The `<big>` markup was dropped; the text is plain game output.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/rmvnews.php`](../../classic-lotgd/rmvnews.php),
[`docs/modules/rmvnews.md`](../../docs/modules/rmvnews.md).
