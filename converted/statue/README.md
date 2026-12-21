# Village Statue

`statue.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A flavour module that honours the most recent dragon slayer. In the capital's description it shows a statue of the
ancient hero MightyE until someone slays the dragon; after that it says the villagers are putting up a statue for the
newest hero, by name. If `showonindex` is on, the login page says "The most recent hero of the realm is: <name>". Each
time any player slays the dragon they become the hero. The module has no page of its own.

## Installing on Resurrection
1. Unzip `statue.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `statue.php` in
   `modules/` and this README in `docs/statue/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `statue` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'statue'` to `resurrection_bundled_modules()` and
   `'statue' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| hero | Who is the statue of (account id) | text | empty (MightyE) |
| showonindex | Show the last dragon slayer on the home page | bool | 1 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/statue/statue.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **Empty `hero` on PHP 8.** The setting is empty until the first dragon is slain, and `"" == 0` is false on PHP 8, so the
  original went to the "newest hero" branch with an empty id, ran a query that found nothing and read a missing `name`
  (a fatal warning, on the village page and on the login page). `hero` is now read as a whole number everywhere.
- The hero's name query binds the account id (`acctid=?`) instead of pasting it into the SQL, and a deleted hero's
  account shows as a blank name instead of an undefined array key. The name is cached as before (`lasthero`).
- Every `get_module_setting()`/`set_module_setting()` names the module. The setting label now says "(account id)".

## Limits on Resurrection
- **The `namechange` hook never fires** on Resurrection (it is not one of the game's hooks), so a hero's rename does not
  clear the cached name early. The cache only exists when the game's data cache is on, and it is also cleared at each
  dragon kill and expires after 15 minutes. The registration is kept, harmless.
- If the hero's account is deleted, the statue text shows a blank name (as in the original).
- A dragon slayer becomes the hero even if an admin set `hero` by hand; the setting is simply overwritten.

## Original
The unconverted module and its documentation: [`classic-lotgd/statue.php`](../../classic-lotgd/statue.php),
[`docs/modules/statue.md`](../../docs/modules/statue.md).
