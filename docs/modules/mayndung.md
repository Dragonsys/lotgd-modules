# Maynerd's Dungeon

`classic-lotgd/mayndung.php` · **Category:** Forest Specials · **Version:** 0.3 · **Author:** Alan Thomson
**Requires:** None
**Source:** mayndung.zip from dragonprime-reborn.ca

## Summary
A comic forest event where the player trips a trap and wakes up in a torture dungeon. Most outcomes drop the player's hitpoints; the "fight" path is broken. Not recommended without fixing.

## What it does
Forest special event (fixed chance 100). Dungeon Master Maynerd asks the player to "lie still". Choices:
- **Accept your fate** – hitpoints are cut to 10%, then a potion sets them to a random 10%–100% of maximum.
- **Struggle** – hitpoints cut to 10% (minimum 1) and all gold on hand is taken.
- **Fight** – offers a "Fight!" link to `forest.php?op=fight`, intended to lead to fights with Redrick the Gimp and then Maynerd (news on win; gold lost on defeat).
- **Lie back and enjoy it** – lose one forest fight and hitpoints cut to 10% (minimum 1).

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – the dungeon encounter, chance 100.

## Database & files
No tables. The "struggle" and "lose" branches run `SELECT ... FROM accounts` over every account and count those with no gold; the result is never used.

## Notes
- The fight path does not work: "Fight" links straight to `op=fight` without ever creating an opponent (the `fight1`/`fight2` setup blocks are never linked from the start), and `specialinc` is cleared at the top of the event and not re-set, so the follow-up request goes to the core forest fight with no enemy.
- Typo `$session['user']['atack']` in the opponent setup; `set_module_pref('wonfight')` writes a pref that is not declared.
- The full accounts-table scan on "struggle" is wasted work on large servers.
- The braces are unusually nested but parse correctly.
