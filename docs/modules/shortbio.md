# Bio Popup System

`classic-lotgd/shortbio.php` · **Category:** RPG · **Version:** 0.1 · **Author:** Rohen von Falkenbruch, slim popup version of the core bio
**Requires:** None
**Source:** lotgd-archivist/dragonprime_lotgd.de (2022-08-02/modules)

## Summary
A compact pop-up version of the core character biography page, meant to be opened from links added by other modules or skins. It adds no links itself and has an SQL injection in its lookup.

## Resurrection compatibility
**Not planned for conversion.** It has an SQL injection and copies the core bio.

## What it does
- `runmodule.php?module=shortbio&char=<acctid or login>` opens a pop-up window showing a character's name, clan rank, race, gender, specialty, mount and bio, with a "Write Mail" icon for logged-in viewers.
- Calls the usual bio hooks (`biotop`, `biostat` with `shortbio=true`, `bioinfo`, `bio-mount`, `clanranks`, `specialtynames`) so other modules can add lines.
- Nothing in this module links to the page; another module or template must build the links.

## Settings
None.

## Player preferences
None.

## Hooks
None (the dohook function is empty).

## Database & files
Reads `accounts`, `clans` and `mounts`. Uses the core image `images/newscroll.GIF`.

## Notes
- **Security:** the module sets `override_forced_nav`, so `char` is fully attacker-controlled. A non-numeric value is put straight into `WHERE login = '$char'` without escaping, an SQL injection open to any logged-in player.
- The target's name and clan name are shown with `output()`, so colour codes work; the bio is passed through `soap()`.
- The dohook function returns nothing, which is harmless only because no hooks are registered.
