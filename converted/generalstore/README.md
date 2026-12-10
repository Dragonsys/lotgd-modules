# General Store

`generalstore.php` · **Category:** Bkobjects · **Version:** 2.0.1 · **Author:** Billie Kennedy

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
An empty village shop framework. It adds **The General Store** to the market street of the village named in
`storelocation`; the store page shows the store's name and description, a "Return to Village" link and empty "Buy
Items" / "Sell Items" headings, then fires the `generalstore` hook so add-on modules (such as `backpack` and
`longbeach`) can add their items. On its own nothing can be bought or sold.

## Installing on Resurrection
1. Copy `generalstore.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `generalstore` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'generalstore'` to `resurrection_bundled_modules()` and
   `'generalstore' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| storename | Name of the store | text | General Store |
| storelocation | Village where the store appears (its name) | text | the game's village name |
| buytype | Type of items the store buys (for add-ons) | text | general |
| selltype | Type of items the store sells (for add-ons) | text | general |
| ownername | Name of the owner (for add-ons) | text | Galdon |
| storedescription | Description of the store | textarea | (empty) |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/generalstore/generalstore.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- `storelocation` was type `location`, which Resurrection does not save (the module could not be configured); it is
  now `text`, holding the village name, with the same default. Its label says to type the village name.
- `storedescription` was type `memo`, also unsupported; it is now `textarea` (up to 4096 bytes).
- The `changesetting` hook's `setting`, `old` and `new` are read with `?? ''`.

## Limits on Resurrection
- Resurrection has one village (no Cities module), so `storelocation` should stay the game's village name. A village
  rename is followed through the `changesetting` hook, as before.
- The doc's note that a `%` in the store name or description breaks the text does not apply here: `output()` with a
  single argument is not passed through `sprintf()` in Resurrection, so those lines are unchanged.
- The `devtest` case in the hook code is never registered (as in the original) and does nothing.
- The add-on modules that fill the store (`backpack`, `longbeach`) are separate and must be converted on their own.

## Original
The unconverted module and its documentation: [`modules/generalstore.php`](../../modules/generalstore.php),
[`docs/modules/generalstore.md`](../../docs/modules/generalstore.md).
