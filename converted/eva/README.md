# Eva's House

`eva.php` · **Category:** Alley · **Version:** 2.0.1 · **Author:** Spider

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A medium's house in the Dark Alley. It adds "Eva's House" under "Shady Houses" in the alley and hides the core Gypsy
Tent link in the alley's village. A seance costs the player's level times 20 gold; after paying, the player sees the
Land of the Shades chat ("Project", 25 lines) and can talk with the dead. Staff with any superuser flag above 1 get a
free "Superuser seance" link.

## Installing on Resurrection
The Dark Alley (`darkalley`) must be converted, installed and active first.

1. Copy `eva.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `eva` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'eva'` to `resurrection_bundled_modules()` and
   `'eva' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/eva/eva.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **`$session[user][superuser]` (breaking on PHP 8).** The original wrote the key as a bare word, a fatal error on PHP
  8 that broke Eva's front room. It is now `$session['user']['superuser']`, read as a whole number.
- **Paying is a POST.** 1.1.2 took the gold on the GET of `op=pay`. "Pay to hold a seance" is now a button in a form
  with the game's one-use action token; the gold is checked and taken in `resurrection_player_mutation()` (the player's
  account locked), so a double click or a replayed form cannot pay twice. A player who cannot afford it sees the
  original's "...the dead may not require money, but she does" page and nothing is taken. After paying, the player is
  sent to the seance page, as in the original. A GET of `op=pay` (a reload, a kept page) only shows the front room.
- The gold debuglog line now reads "spent <cost> gold to speak to the dead". The original passed the cost as the
  second argument (the log's target account), so the line literally read "%s".
- The cost is a whole number.
- The front room begins a due new day with `resurrection_checkday_on_rollover()` (1.1.2 called `checkday()`).
- Declares `"requires"=>array("darkalley"=>"1.2|...")`, so the module does not load without the Dark Alley (the
  original refused to install without it; that check is kept).

## Limits on Resurrection
- The seance page itself does not check that the seance was paid (as in the original): after paying, a reload or the
  kept page shows it again for free. The only payment gate is the nav and form on the front room.
- With the default alley village (the capital) the Gypsy Tent link is hidden from the village while Eva's House is
  active (that is what the module does).
- The module's own hook `eva-footer` is still called at the bottom of each page; no converted module uses it.

## Original
The unconverted module and its documentation: [`modules/eva.php`](../../modules/eva.php),
[`docs/modules/eva.md`](../../docs/modules/eva.md).
