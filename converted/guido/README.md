# Guido the Goblin

`guido.php` · **Category:** General · **Version:** 2.0 · **Author:** Chris Vorndran

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A player who owes the bank money (a negative bank balance) cannot fight the Green Dragon. Opening the dragon's lair sends them to Guido the goblin
debt collector's dark room instead, where he names the debt. A player who carries at least that much gold can pay it off with one button; the gold goes to
the bank and the debt is cleared, and the way to the dragon opens. A player without the gold is told to come back with it.

## Installing on Resurrection
1. Copy `guido.php` into the game's `modules/` folder. Copy the `assets/guido` folder into the game's `assets/` folder.
2. Resurrection only installs modules on its bundled list. Add `'guido'` to `resurrection_bundled_modules()` and
   `'guido' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None. The `guido_block` hook (other modules can set `break` to let a player past Guido) is kept as it was.

## Changes from the original
- Version raised from 1.02 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/guido.php`](../../modules/guido.php),
[`docs/modules/guido.md`](../../docs/modules/guido.md).
