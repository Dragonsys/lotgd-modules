# Drunkness Bar

`drnknsbar.php` · **Category:** Stat Display · **Version:** 2.0 · **Author:** Death Dragon, bug fixed by MarcTheSlayer

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds a "Drunkeness" line under Personal Info in the character stats, a word based on the bundled drinks module's
`drunkeness` preference: up to 5 Sober, 20 Buzzed, 40 Tipsy, 60 Drunk, 80 Sloshed, otherwise Hammered (values over 100
count as 100). Despite the name it shows a word, not a bar. Requires the drinks module (bundled with Resurrection,
version 1.1) installed and active.

## Installing on Resurrection
1. Copy `drnknsbar.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'drnknsbar'` to `resurrection_bundled_modules()` and
   `'drnknsbar' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.
- Cast the drinks module's `drunkeness` preference to an integer, so a missing or odd value always matches a step and
  never reads an undefined array key (fatal on Resurrection).

## Limits on Resurrection
None known. Resurrection's drinks module keeps the preference name `drunkeness`, still declares it as a range of 0 to
100 (it caps a drink at 100) and is version 1.1, so the `requires` check passes.

## Original
The unconverted module and its documentation: [`modules/drnknsbar.php`](../../modules/drnknsbar.php),
[`docs/modules/drnknsbar.md`](../../docs/modules/drnknsbar.md).
