# AutoResurrection

`autoresurrection.php` · **Category:** General · **Version:** 2.0 · **Author:** Damien

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Marks dead characters as alive again after a number of real-time days, whether or not the player signs in, so they come
back as PvP targets. The time of death is recorded when a dead player opens the Shades, the graveyard or the news, and for
the loser of a PvP fight. The Shades and the graveyard show "You'll be automatically resurrected in N days (real time)".
Once a day the maintenance run revives everybody whose recorded death is old enough and posts "Some of us are once again back
in the book of the living." to the news. A player's own new day clears the record.

## Installing on Resurrection
1. Copy `autoresurrection.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'autoresurrection'` to `resurrection_bundled_modules()` and
   `'autoresurrection' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| deadtime_nodks | Days dead before the automatic resurrection, players with no dragon kills (1 to 30) | 4 |
| deadtime_dks | The same for players with dragon kills (1 to 30) | 4 |

Player preferences, kept by the module: `deadflag` (has died), `timeofdead` (the time, as a number).

## Changes from the original
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- The PvP victim is taken from the `battle-victory` hook's own arguments (`type` is `pvp`, `acctid` is the loser). The original read the
  global `$badguy`, which the game's PvP code does not set for this hook.
- The daily run updates the revived accounts with one bound query per 200 accounts instead of building one long text query
  of "OR" parts, and the numbers are cast.
- The `$` in the colour code of the countdown line is escaped, so PHP 8 does not read it as a variable.
- The dead players are read with a `foreach` over the query result.

## Limits on Resurrection
- The game works out `alive` from the hit points on every page, so a revived player (alive in the database, 0 hit points) is
  a valid PvP target only until their next page. Their next new day restores them for real, as in 1.1.2.
- A dead player whose death time was never recorded counts as dead since 1970 and is revived at the next daily run (as in the original).
- The "daily" run is the game's `newday-runonce` hook: it runs when the daily maintenance (`cron.php` or the web cron) runs.

## Original
The unconverted module and its documentation: [`modules/autoresurrection.php`](../../modules/autoresurrection.php),
[`docs/modules/autoresurrection.md`](../../docs/modules/autoresurrection.md).
