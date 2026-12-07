# Keep Favor

`keepfavor.php` · **Category:** Dragonkill · **Version:** 2.0 · **Author:** Jigain To'lerean

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
When a player kills the dragon, the game resets most account fields. This module adds `deathpower` (Ramius's favor)
to the fields kept, so favor carries over the dragon kill. It has no player-visible interface.

## Installing on Resurrection
1. Copy `keepfavor.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'keepfavor'` to `resurrection_bundled_modules()` and
   `'keepfavor' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Replaced the short open tag `<?` with `<?php` (doc Notes: with `short_open_tag` off the module did not load).
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/keepfavor.php`](../../modules/keepfavor.php),
[`docs/modules/keepfavor.md`](../../docs/modules/keepfavor.md).
