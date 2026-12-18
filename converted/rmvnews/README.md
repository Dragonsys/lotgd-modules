# Remove News

`rmvnews.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Chris Vorndran

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Adds a "Remove News" link to the biography page for staff who may edit users. The page names the character and how many
news entries it has, asks first, and then deletes every news entry of that character. The deletion is written to the
game log.

## Installing on Resurrection
1. Copy `rmvnews.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'rmvnews'` to `resurrection_bundled_modules()` and
   `'rmvnews' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.11 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/rmvnews.php`](../../modules/rmvnews.php),
[`docs/modules/rmvnews.md`](../../docs/modules/rmvnews.md).
