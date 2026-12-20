# Coffers only for Dwelling Owner

`classic-lotgd/owncof.php` · **Category:** Dwellings · **Version:** 20051220 · **Author:** Sixf00t4
**Requires:** dwellings 20051110
**Source:** owncof.zip from dragonprime-reborn.ca

## Summary
Small add-on for the Dwellings system that hides the coffers link inside a dwelling from everyone except its owner. The file ends with a stray word that breaks it on PHP 8.

## What it does
- When a player is inside a dwelling and is not its owner, the "coffers" nav (`runmodule.php?module=dwellings&op=coffers&dwid=N`) is blocked. Key holders can still enter, but cannot use the coffers.

## Settings
None.

## Player preferences
None.

## Hooks
- `dwellings-inside`: looks up the dwelling owner and blocks the coffers nav for non-owners.

## Database & files
Reads `dwellings.ownerid`.

## Notes
- The file ends with `php?>` instead of `?>`. The bare `php` is an undefined constant: a warning on PHP 7, a fatal error on PHP 8 when the file is loaded. Remove the word.
- Only the nav is hidden; the coffers op in dwellings is not itself protected (it relies on core's forced navigation, which is enough in normal play).
- `dwid` is put into SQL unquoted (it comes from the dwellings module).
