# Guido the Goblin

`guido.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A player who owes the bank money (a negative bank balance) cannot fight the Green Dragon. Opening the dragon's lair sends them to Guido the goblin
debt collector's dark room instead, where he names the debt. A player who carries at least that much gold can pay it off with one button; the gold goes to
the bank and the debt is cleared, and the way to the dragon opens. A player without the gold is told to come back with it.

## Installing on Resurrection
1. Unzip `guido.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `guido.php` in
   `modules/`, its banner and `LICENSE` in `assets/guido/` and this README in `docs/guido/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `guido` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'guido'` to `resurrection_bundled_modules()` and
   `'guido' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None. The `guido_block` hook (other modules can set `break` to let a player past Guido) is kept as it was.

## Changes from the original
- Version raised from 1.02 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/guido/guido.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard. Paying is a page with a POST form and the game's tokens: a link, a form sent twice, made by hand, or sent after the gold or the debt changed is
  refused and nothing is taken. The gold and the debt are checked again inside the one transaction that pays.
- A player with exactly as much gold as the debt can pay (the original needed more than the debt).
- The debt check runs on the dragon page and on the form that starts the fight, so a begin form kept open from before the debt cannot be used to start the fight.
  A fight that is already going on is left alone.
- The payment is written to the debug log.
- Guido has a banner picture of his own (`assets/guido/scene.webp`) on his page, shown through the game's `scene` hook (Resurrection Enhanced 1.8.0 or later).
  A player with no debt who opens Guido's page is told he has no claim on them.

## Limits on Resurrection
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).
- The bank must allow borrowing for anyone to be in debt; the game's bank does.

## Original
The unconverted module and its documentation: [`classic-lotgd/guido.php`](../../classic-lotgd/guido.php),
[`docs/modules/guido.md`](../../docs/modules/guido.md).
