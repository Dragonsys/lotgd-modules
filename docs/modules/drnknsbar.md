# Drunkness Bar

`classic-lotgd/drnknsbar.php` · **Category:** Stat Display · **Version:** 1.1 · **Author:** Death Dragon, bug fixed by MarcTheSlayer
**Requires:** drinks 1.1 (core module)
**Source:** drnknsbar.zip from dragonprime-reborn.ca

## Summary
Shows the player's drunkenness level from the core drinks module as a word in the character stats.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [Stat Panel](statpanel.md) (`statpanel`), replaces it, together with the nine other stat display modules: a new module for Resurrection Enhanced, in [enhanced/statpanel/](../../enhanced/statpanel/README.md).

## What it does
Adds a "Drunkeness" line under Personal Info in the stats panel, based on the `drunkeness` pref of the drinks module: up to 5 Sober, 20 Buzzed, 40 Tipsy, 60 Drunk, 80 Sloshed, otherwise Hammered (values capped at 100).

## Settings
None.

## Player preferences
None.

## Hooks
- `charstats` – adds the stat line.

## Database & files
None.

## Notes
Despite the name it shows a word, not a bar.
