# Additional Payment Methods

`addpayment.php` · **Category:** Administrative · **Version:** 2.0 · **Author:** Rolland

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds an "Additional Payment Methods" link under "Other Info" in the Hunter's Lodge. The page tells players how to
donate by post (a cheque or cash) to the name and address the admin enters, and asks them to include their username.
The admin then credits the points by hand.

## Installing on Resurrection
1. Copy `addpayment.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'addpayment'` to `resurrection_bundled_modules()` and
   `'addpayment' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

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
- Added the entry guard and removed the closing `?>`.
- Nothing else needed changing: the page only shows text and changes nothing.

## Limits on Resurrection
- The module keeps `allowanonymous`, so anyone with the address (`runmodule.php?module=addpayment`), signed in or not,
  can read the postal address, as in the original.
- The author name in the module info keeps its colour codes; the Modules page shows them as colours.

## Original
The unconverted module and its documentation: [`modules/addpayment.php`](../../modules/addpayment.php),
[`docs/modules/addpayment.md`](../../docs/modules/addpayment.md).
