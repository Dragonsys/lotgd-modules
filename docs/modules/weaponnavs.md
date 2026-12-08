# Weapon/Armour Navs (For Translators)

`modules/weaponnavs.php` · **Category:** General · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds each weapon and armor in the shops as its own "Buy..." nav link with name and price, so items can be bought from the nav bar (the title says it is meant to help translators).

## What it does
- In the weapon and armor shops, it replaces the normal "back to village" nav with "Back to <location>" (`village.php?back=1`).
- On the shop's main listing (no `op`), each available item gets a nav entry "<name> (<price> gold)" linking to `weapons.php?op=buy&id=…` or `armor.php?op=buy&id=…`. Items flagged `skip` or `unavailable` get no link.

## Settings
None.

## Player preferences
None.

## Hooks
- `modify-weapon` (priority INT_MAX, runs last) – adds per-item buy navs.
- `modify-armor` (priority INT_MAX) – same for armor.
- `footer-weapons`, `footer-armor` – registered but not handled in `dohook` (no effect).

## Database & files
None.

## Notes
- Uses the stock per-item `modify-weapon`/`modify-armor` hooks of the 1.1.x shops (row fields `weaponid`/`armorid`, `value`, plus the optional `skip` and `unavailable` flags other modules set).
- Items the player cannot afford still get a nav link; the shop's buy step does the gold check.
- `blocknav("village.php", false)` blocks only the exact village link; the replacement adds `?back=1` so it is not blocked itself.
