# Random Bounty

`rndbounty.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event where "the authorities" put a bounty on the player: a random 100 to (`max` x player level) gold
(default up to 1000 x level) is added to Dag Durnick's bounty list against them, with a news line. The player is
told their total open bounty. Other players collect it through Dag Durnick's bounty system by beating them in PvP.

## Installing on Resurrection
Needs Dag Durnick (`dag`), which is bundled with Resurrection: install and activate it first. While `dag` is not
active, the event is never drawn.

1. Unzip `rndbounty.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `rndbounty.php` in `modules/` and this README in `docs/rndbounty/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `rndbounty` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'rndbounty'` to `resurrection_bundled_modules()` and
   `'rndbounty' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| max | Maximum bounty (multiplied by the player's level) | int | 1000 |

## Changes from the original
- Version raised from 1.23 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rndbounty/rndbounty.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **The bounty table.** Checked against Resurrection's bundled `dag` (1.3): its table is `bounty` (`bountyid`,
  `amount`, `target`, `setter`, `setdate`, `status`, `winner`, `windate`), open bounties have `status` 0, and a bounty
  counts from its `setdate` on. The event inserts a row with the bounty as `amount`, the player as `target`, `setter`
  0 (as Dag's own administrator bounties) and `setdate` now, as in the original.
- **SQL.** Both queries now bind every value (`amount`, `target`, `setdate`; the target in the total) as parameters.
  The total query used the unprefixed table name `bounty`; it now uses `db_prefix("bounty")` and sums in SQL
  (`SUM(amount)`).
- `$row[amount]` used a bare word as array key, an undefined constant (a fatal error on PHP 8 whenever the player had a
  bounty), and `$total` was never initialised. Both are gone with the `SUM()` query; the total is read with a default
  of 0.
- `or die(sql_error($sql))` removed (rule 9; `db_query()` stops the page on a database error itself).
- The bounty is a whole number of at least 1 (`e_rand()` can return a float; with `max` set to 0 the original could
  insert a bounty of 0, which Dag refuses to pay out, so every later claim on the player would fail).
- **Dag inactive.** A new `collect-events` hook gives the event chance 0 while `dag` is not active (it shares the draw
  out again exactly as the game's `module_collect_events()` does). If the event is still started (a developer's
  event trigger), it only prints a line and writes nothing.
- The setting and the level are cast to integers; the setting is read with the module named.

## Limits on Resurrection
- Live test: the inserted row against Dag's lists (the bounty should appear at once in Dag's list and in the player's
  total) and a PvP claim of it.
- The bounty ignores Dag's own rules for player-set bounties (minimum target level, maximum per level, daily count),
  as in the original.
- Weight 100 is high for an event that only hurts the player, as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/rndbounty.php`](../../classic-lotgd/rndbounty.php),
[`docs/modules/rndbounty.md`](../../docs/modules/rndbounty.md).
