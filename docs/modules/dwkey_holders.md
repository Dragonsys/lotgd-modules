# Dwelling Key Holders

`classic-lotgd/dwkey_holders.php` · **Category:** Dwellings · **Version:** 0.0.1 · **Author:** MarcTheSlayer for Contessa
**Requires:** dwellings 20060105
**Source:** Dwellings__dwkey_holders_v0.0.1.zip from dragonprime-reborn.ca

## Summary
Adds a "Key Holders" page inside dwellings that lists everyone who currently holds a key.

## What it does
Inside a dwelling, a "Key Holders" nav (Dwellings Extras) opens a numbered list of the names of all players holding a key to that dwelling, in key order, with a link back to the dwelling. The nav is not added when another module has blocked the "Turn in Key" link for that dwelling (for example `dwinns` blocks it for guests), so it follows the same visibility.

## Settings
None.

## Player preferences
None.

## Hooks
- `dwellings-inside` (priority 90) – adds the nav.

## Database & files
Reads `dwellingkeys` and `accounts`.

## Notes
Visitors to public dwellings (e.g. trespassers in public shacks) also get the link, since nothing blocks the key-return nav for them.
