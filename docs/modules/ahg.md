# Advanced Hunting Grounds

`classic-lotgd/ahg.php` · **Category:** Village · **Version:** 1.1 · **Author:** Jeremy Darling
**Requires:** None
**Source:** ahg.zip from dragonprime-reborn.ca

## Summary
An unfinished high-level hunting area meant to let veteran players level past 15. Its installer swaps out the core `lib/experience.php` with a file that is not in the archive, which would break the game. Do not install it.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Levels players past 15 by replacing a core file; Resurrection's experience table and training stop at level 15. Details: Its install renames the core lib/experience.php and puts its own file in its place (that file is missing from the archive). Changing a core file is outside what a module can do on Resurrection, and the core's own rules stop at level 15: lib/experience.php caps exp_for_next_level() at level 15 and lib/training_combat.php:41 refuses training above level 14. The module is also unfinished. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Village nav** "Advanced Hunting Grounds" (other nav section) in `ahgloc` for players above `minlevel` (13) **and** above `mindks` (10). Both checks are "greater than".
- The entrance text promises levels past 14, new items and powers, and a cost of 2 forest fights a day plus experience and item loss on death. None of those costs or rewards is implemented.
- **Inside:** "Seek out the evils within" costs one turn and starts a fight with a random creature of the player's level from the creatures table. If none exist, a monster is generated (Dragon, Orc, Halfling, Dwarf, Elf, Dark-Elf or Unicorn with random name parts and stats scaled from the player). Fights use a modified copy of the core battle script. Victory and defeat go through the core forest outcomes.
- About a third of the time a "Seek the Healer" link appears when hurt. The healer costs log(level) × (missing HP − 10) gold, with 10–100% options.
- The village link inside only appears on a random roll (about 14%) or when the player is out of turns.
- Before each page, `ahg_CheckForLevel()` tries to level the player when experience exceeds the next level's requirement (+10 max HP, +5 soul points, +1 attack, +1 "defence").

## Settings
| Setting | Description | Default |
|---|---|---|
| minlevel | Minimum level to enter (strictly greater) | 13 |
| mindks | Minimum DKs (strictly greater) | 10 |
| ahgloc | Where the Hunting Grounds appear | capital village |

## Player preferences
None.

## Hooks
- `changesetting`: follows village renames.
- `village`: entrance nav.
- `newday`: empty.

## Database & files
- **Install renames the core `lib/experience.php` to `experience.php.old` and moves `modules/ahg/new_experience.php` into its place. That file is not in the archive**, so installing leaves the game without `lib/experience.php`. Uninstall reverses this.
- Helper files in `modules/ahg/`: `mod_ahg.php` (hunt menu), `mod_healer.php`, `dobattle.php`, `battle.php` (copied core battle), `fightnav.php`, `monsters.php` (monster generator). `modules/ahg/ahg/` holds an identical duplicate.
- Reads the `creatures` table.

## Notes
- **Core file replacement:** the module writes over and renames core files. With the replacement missing, installing breaks levelling and the experience display for everyone.
- `modules/ahg/fightnav.php` declares a global `fightnav()` function with the same name as core `lib/fightnav.php`. If both are loaded in one request, PHP stops with a "cannot redeclare" fatal error.
- `ahg_CheckForLevel()` compares against an undefined global `$maxlev`, so it never levels anyone. It also writes `defence` (misspelt), not `defense`.
- `ahg_run()` uses `$session` without `global`, so the superuser grotto/new day navs never show.
- `monsters.php` runs `eval()` on attack scripts in its own data array. This is not user input, but it is fragile.
- `forestdefeat($badguy,"traveling to $city")` uses an undefined `$city`.
- The page include is built from `op` (`modules/ahg/mod_$op.php`), guarded only by `file_exists` and forced navigation.
