# Itemdat Editor

`classic-lotgd/itemdat_editor.php` · **Category:** Administrative · **Version:** 0.6.04 · **Author:** Antic
**Requires:** None
**Source:** itemdat.zip from dragonprime-reborn.ca

## Summary
A German-language item database ("itemdat") with class-based rules: admins define item prototypes and per-class rules, and the module handles monster drops, PvP looting, loss on death and dragon kill, daily buffs and expiring items. Other modules (shops, backpack `rsequip`, houses) use the `itemdat` table for actual item use.

## Resurrection compatibility
**Not planned for conversion.** A framework or shell module whose users are not converted, so it does nothing alone.

## What it does
- **Grotto nav** "Item Editor" (Module Configurations, needs Edit Mounts permission). The editor lists item classes with total/active counts and lets the admin activate/deactivate or delete whole classes, list items in a class (paged), edit/create items (name, class, owner id, description, active flag, three free values, three prices and a full buff definition), and edit each class's rule.
- **Class rule fields:** delete on DK, reactivate buff on new day, monster drop rate, PvP drop rate, death loss rate, tradeable, where it drops (e.g. forest, travel), location (village), target monsters (comma list matched against the creature name), min/max DK and level, "new class" (the dropped copy is created in this class, so prototypes are kept as e.g. `xxx.Prot`), sell value factors, day counter (`itemv3`), what to do with items of deleted accounts/expired counters (delete or return to pool), random daily activation.
- **Forest/battle victory:** with the class drop rate, an unowned active item matching the place, village, creature, DK and level limits is given to the player (or a copy is created in the "new class"). Blocked if the rsequip backpack is full.
- **Battle defeat:** with the class death rate, one owned item is lost (deleted or returned to the pool).
- **PvP:** the winner may take one random item from the loser (PvP rate); on a PvP loss the attacker may lose an item to the defender.
- **Dragon kill:** owned items of classes flagged "delete on DK" are deleted.
- **New day:** buffs of owned active items in buff/counter classes are applied, counters count down, expired items are deleted or returned.
- **New day (once per server day):** random activation for "act" classes; items owned by deleted accounts are deleted or returned to the pool.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – editor nav.
- `pvpwin`, `pvploss` – PvP looting.
- `battle-victory`, `battle-defeat` – drops and losses.
- `dragonkill` – DK deletion.
- `newday` – item buffs and counters.
- `newday-runonce` – random activation and orphan cleanup.

## Database & files
- Creates tables `itemdat` (items, both prototypes and owned copies) and `itemclass` (rules). Not dropped on uninstall.
- Hook and page code in `modules/itemdat/` (`install.php`, `run.php`, one file per hook).

## Notes
- The CREATE TABLE statements use `TYPE=MyISAM`, which fails on MySQL 5.5+; create the tables manually there.
- Player names are written into SQL unescaped (`ownername='{$session['user']['name']}'`); a name or title containing an apostrophe breaks the query. Item names from prototypes are also copied unescaped.
- The editor saves arbitrary `$_POST` keys into UPDATE/INSERT statements and uses `class`/`itemid` from the URL unescaped (admin-only).
- The battle-victory loop reads one past the end of the monster list (`<=count`).
