# Charm Drain

`classic-lotgd/cpdrain.php` · **Category:** RPG · **Version:** 1.01 · **Author:** Christian Rutsch, translation by Enderandrew
**Requires:** None
**Source:** cpdrain.zip from dragonprime-reborn.ca

## Summary
A small staff tool for roleplay-heavy servers: adds a form to the village page where staff can type a player's login to take 1 charm from them and announce it in the village chat and news.

## Resurrection compatibility
**Not planned for conversion.** It is a gag that staff use in roleplay.

## What it does
- Any user with any superuser flag sees, at the bottom of the village page (when not in a special event), a text box "Remove charm and respect for roleplaying poorly".
- Submitting a login name: if exactly one account has that login, its charm is reduced by 1, a news item "X punished Y for posting out of character!" is added, and a commentary line is injected into the village chat as the staff member ("...cast a killing glance on Y! Y looses some charm for begging on the village square!"). The staff member is then redirected to the village.
- Despite the wording, only charm is changed.
- The readme (`modules/cpdrain/readme.txt`) has no install steps beyond activating the module.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-village` – shows the form to superusers.

## Database & files
Reads and updates `accounts` (uses the bare table name `accounts`, ignoring any configured DB prefix).

## Notes
- **Security:** the POSTed login name is put into the SELECT and UPDATE unescaped, so on PHP 5.4+ it is SQL-injectable. Only staff can reach the form (the run link is only registered for them), so the risk is limited to staff accounts.
- The module's functions use the prefix `CPdrain` and the form posts to `module=CPdrain`. On a case-sensitive file system (Linux) the module is installed as `cpdrain` and `runmodule.php?module=CPdrain` will not find `modules/CPdrain.php`, so the form will not work there.
- `$session[user][name]` uses bare words as array keys, a fatal error in PHP 8.
- No check that the target exists beyond the row count; charm can go negative.
