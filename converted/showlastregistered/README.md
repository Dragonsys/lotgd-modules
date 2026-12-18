# Show Last Regs for Grotto

`showlastregistered.php` · **Category:** Administrative · **Version:** 2.0 · **Author:** Oliver Brendel

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Adds a "Latest Registrations Overview" page to the Grotto, for staff who moderate comments or handle petitions. It lists
the 30 newest accounts, newest first, with the date of registration, the last IP address and the unique ID of each, so a
registration run by one person with several accounts is easy to spot. Megausers also get an Edit link on each row.

## Installing on Resurrection
1. Copy `showlastregistered.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'showlastregistered'` to `resurrection_bundled_modules()` and
   `'showlastregistered' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.
- The page shows IP addresses and unique IDs, so the page itself checks the staff flag (comment moderators or petition
  staff; the game's refusal for everyone else) instead of relying on the hidden link, and the link is shown only to them.
  Nothing of the list reaches an ordinary player or a visitor.
- The query is bound and sorted by registration date, then account number, so accounts with the same time have a fixed
  order. All the accounts shown are text-escaped (a character name holding markup is shown as text; colour codes work).
- The page uses the game's table helpers (a caption, a summary line, columns with labels) and the Grotto navigation. The
  Grotto link is named like the page ("Latest Registrations Overview").
- The Edit links (to the user editor) are shown only to megausers, who can open it.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/showlastregistered.php`](../../modules/showlastregistered.php),
[`docs/modules/showlastregistered.md`](../../docs/modules/showlastregistered.md).
