# Mass Companion Healing

`mch.php` · **Category:** Companions · **Version:** 2.0.1 · **Author:** Iori

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds "Heal all companions" to the mercenary camp, so a player with several injured companions heals them in one step. The camp
shows it with the price when the player has at least the set number of injured companions that can be healed. Choosing it opens
a small page that names the price and has a confirming button; the button heals every healable companion to full and takes the gold.

## Installing on Resurrection
1. Unzip `mch.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `mch.php` in
   `modules/`, its banner and `LICENSE` in `assets/mch/` and this README in `docs/mch/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mch` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mch'` to `resurrection_bundled_modules()` and
   `'mch' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| all | Mass healing is offered in every town with a mercenary camp | 1 |
| avail | The town where it is offered when `all` is off (the village name, up to 25 characters) | the game's village name |
| req | How many injured companions a player must have to see the option (at least 1) | 2 |
| disp | Show which companions were healed | 1 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mch/mch.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard. The price is the game's own formula for one companion, `round(ln(level + 1) x (missing hit points + 10) x 1.33)`,
  taken over all the injured companions together. The original used variables it never set (`$hp`, `$inc`, a misspelled nav text), kept the price in a preference the module never declared,
  and took it from the gold when the page was opened, with no check that the player could still pay.
- The healing is a page with a POST form and the game's tokens: the nav only opens the page, and the page names the price. A form sent twice, made by hand,
  or sent after the gold or the companions changed is refused, and the price is worked out again inside the one transaction that heals and takes the gold.
- The nav is shown greyed out (no link) when the player cannot pay, and only on the camp's main page.
- A companion that cannot be healed (`cannotbehealed`) is never counted or healed.
- The `avail` setting is a plain text setting (the game has no village chooser); a `req` of 0 or less counts as 1.
- The module has its own banner picture (`assets/mch/scene.webp`) for the healing page, shown through the game's `scene` hook
  (Resurrection Enhanced 1.8.0 or later).
- A line is written to the debug log for each payment.

## Limits on Resurrection
- The game's own Healer's Hut and the camp's "Heal a companion" already heal one companion at a time; this module only adds the heal-all step.
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).

## Original
The unconverted module and its documentation: [`classic-lotgd/mch.php`](../../classic-lotgd/mch.php),
[`docs/modules/mch.md`](../../docs/modules/mch.md).
