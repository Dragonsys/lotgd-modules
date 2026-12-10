# Pumpkin Carving - Haunted Castle

`pumpkinhouse.php` · **Category:** Haunted House · **Version:** 2.0 · **Author:** Red Yates, Edits by KainStrider for Haunted House

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A pumpkin-carving contest in the pumpkin patch of the Haunted House garden (`hauntedhouse`). Players pay a little gold
to carve a pumpkin, once a day by default. Most pumpkins win the price back or three times it; 1 in 30 wins First
Prize: five times the price, a short combat buff, and a pedestal in the village square with the winner's name.

## Installing on Resurrection
Install and activate **Haunted House** (`hauntedhouse`) first.

1. Copy `pumpkinhouse.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'pumpkinhouse'` to `resurrection_bundled_modules()` and
   `'pumpkinhouse' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| perday | Tries at carving per day | 1 |
| cost | Gold to carve a pumpkin | 25 |
| pumpkinloc | Village where the winning pumpkin is shown (blank: the capital) | blank |
| winner | Account whose pumpkin is on display (set by the game) | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Declares that it needs `hauntedhouse`, so the game won't install it alone.
- **The pedestal no longer crashes the village.** The winner's name was read with `db_query_cached()`, which
  Resurrection doesn't have (and the cache never cleared); it is now an ordinary query with the account id bound.
- The pedestal shows in the capital when `pumpkinloc` is blank, instead of never showing.
- Carving checks the daily tries and the gold again, so a reloaded page can't carve twice or carve without gold.
- Removed the unused village hook.
