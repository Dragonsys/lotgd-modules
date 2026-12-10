# Additional Payment Methods

`addpayment.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Rolland

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds an "Additional Payment Methods" link under "Other Info" in the Hunter's Lodge. The page tells players how to
donate by post (a cheque or cash) to the name and address the admin enters, and asks them to include their username.
The admin then credits the points by hand.

## Installing on Resurrection
1. Copy `addpayment.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `addpayment` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'addpayment'` to `resurrection_bundled_modules()` and
   `'addpayment' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name | (empty) |
| street | Street and house number | (empty) |
| town | Town/City | (empty) |
| state | State/County | (empty) |
| code | Postal/Zip code | (empty) |
| country | Country | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/addpayment/addpayment.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- Nothing else needed changing: the page only shows text and changes nothing.

## Limits on Resurrection
- The module keeps `allowanonymous`, so anyone with the address (`runmodule.php?module=addpayment`), signed in or not,
  can read the postal address, as in the original.
- The author name in the module info keeps its colour codes; the Modules page shows them as colours.

## Original
The unconverted module and its documentation: [`modules/addpayment.php`](../../modules/addpayment.php),
[`docs/modules/addpayment.md`](../../docs/modules/addpayment.md).
