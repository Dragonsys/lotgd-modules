# Riddling Gnome (Evil Riddles)

`classic-lotgd/Evilriddles.php` · **Category:** Forest Specials · **Version:** 1.2 · **Author:** Joe Naylor Edited by Zachary Bridges
**Requires:** None
**Source:** TR.zip from dragonprime-reborn.ca

## Summary
A harsher copy of the core Riddling Gnome (`riddles`) forest special: a correct answer usually pays 10 gems, a wrong answer kills the player. As shipped it cannot be installed (wrong include file name) and clashes with the core `riddles` module.

## Resurrection compatibility
**Not planned for conversion.** A harsher copy of `riddles` that cannot be installed as shipped (wrong file name and include) and clashes with it.

## What it does
- Forest special event (weight 100). The gnome offers 10 gems for solving a riddle, death for failing.
- **Yes**: a random riddle from the `Evilriddles` table; the player types an answer. Answers are normalised (leading words like "a", "the", "your" and endings like "s", "ing", "ed" removed) and allowed a Levenshtein distance of 2 for answers longer than 2 characters. Multiple answers are separated by `;`.
  - Correct (1–10 roll): 1–7 = +10 gems; 8–9 = +1 forest fight; 10 = +1 specialty use, or level × 10 experience if no specialty.
  - Wrong: the gnome stabs you – dead (HP 0, link to the Shades), plus one of: lose up to level × 10 gold (50%), lose a forest fight or a charm point (33%), or lose a charm point (17%).
- **No**: nothing happens.
- **Riddle Editor** (grotto "Module Configurations", for SU_EDIT_RIDDLES or the `canedit` pref): list, add, edit, delete riddles.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| canedit | Has access to the riddle editor | 0 |

## Hooks
- `superuser` – Riddle Editor link.
- Event hook `forest` – the gnome (chance 100).

## Database & files
- Table `Evilriddles` (`id`, `riddle`, `answer`, `author`), created and filled with 157 riddles by `modules/Evilriddles/Evilriddles_install.php` (an identical copy is in `modules/Evilriddles/TR/Evilriddles/`). Dropped on uninstall.

## Notes
- Install does `require_once("modules/Evilriddles/riddles_install.php")`, but the bundled file is `Evilriddles_install.php`, so install fails with a fatal error. The install file also uses `TYPE=InnoDB`, which MySQL 5.5+ rejects (needs `ENGINE=`).
- `run()` calls `riddles_editor()`, but this module's function is `Evilriddles_editor()`, so the Riddle Editor link is a fatal error (unless core `riddles` happens to be loaded).
- It declares the same global function `riddles_filterwords()` as core `modules/riddles.php`; any request that loads both modules (for example the grotto page, where both hook `superuser`) dies with "Cannot redeclare".
- Debug log lines say "1 gem"/"2 gems" although 10 are given.
- The editor puts POSTed riddle/answer/id values into SQL unescaped (editor-only access).
