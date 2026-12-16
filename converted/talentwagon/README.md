# TalentWagon

`talentwagon.php` · **Category:** Village · **Version:** 2.0 · **Author:** matt@mattmullen.net

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A wagon where a man offers two jobs a day (Minstrel, Actor, Dancer, Piper; which two depends on the player's age in game
days). The player must be charming enough (charm 4 to 40). A player who is charming enough for the job is paid gold and
may gain a charm point; one who is not loses gold and hitpoints. A second job the same day costs 2 forest fights.

## Installing on Resurrection
1. Copy `talentwagon.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'talentwagon'` to `resurrection_bundled_modules()` and
   `'talentwagon' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| justice | Amount of justice (not used by the module) | range 1 to 10 | 5 |
| talentwagonloc | Where the wagon is (village name) | string, 50 | the village's name |

| Preference | Description | Type | Default |
|---|---|---|---|
| workedtoday | Whether the player has worked today | bool | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`. `talentwagonloc` was a `location` setting, which Resurrection
  refuses; it is now a `string` of 50 characters with the same default and follows a renamed village. Colour codes and a
  stray non-UTF-8 bullet byte were removed from the author and the job list.
- **A job is a POST.** The job links did the job on a GET. Each job is now a button in its own form with the game's
  one-use action token (a separate scope for each job). The context holds the player's age and whether they have worked
  today, so a form from before the first job of the day, or from another day, is refused. A bare GET, a form sent twice,
  a token of another job and a forged post change nothing. A form from before the day rolled over is refused, and the
  wagon's front page starts a due new day first.
- The job runs in `resurrection_player_mutation()` with the module's preference rows locked, and checks again that the
  job is one of today's two and that the player may work. The turns taken for a second job and the gold and hitpoints
  lost can never go below 0.
- **A failed job can no longer kill.** The original could take more hitpoints than the player had, leaving a living
  player at 0 or less. The loss is now at most the hitpoints above 1.
- Each job is logged with `debuglog`; `workedtoday` is reset by the `newday` hook.

## Limits on Resurrection
- The `justice` setting was never used by the original and is still not used (its label says so).

## Original
The unconverted module and its documentation: [`modules/talentwagon.php`](../../modules/talentwagon.php),
[`docs/modules/talentwagon.md`](../../docs/modules/talentwagon.md).
