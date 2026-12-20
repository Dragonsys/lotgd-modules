# Collectibles HoF

`classic-lotgd/collecthof.php` · **Category:** Stat Display · **Version:** 1.0 · **Author:** Dorian, based on code by Chris Vorndran
**Requires:** None (needs the `cowner` table from Collectibles Editor)
**Source:** collectibles.zip from dragonprime-reborn.ca

## Summary
Adds a Hall of Fame page ranking players by how many collectibles they own.

## What it does
- **Hall of Fame**: "Collectibles" under Warrior Rankings lists players by number of items in `cowner`, `pp` per page (default 50), skipping locked accounts and superusers hidden from leaderboards.
- Return links go to the HoF and to the village (or shades if dead).

## Settings
| Setting | Description | Default |
|---|---|---|
| pp | Results per HoF page | 50 |
| dispad | Show superusers in HoF listing | No |

## Player preferences
None.

## Hooks
- `footer-hof`: "Collectibles" nav.

## Database & files
Reads `cowner` and `accounts`.

## Notes
- `dispad` is read but never used; filtering relies only on the core "hide from leaderboard" flag.
- The list shows login names rather than display names, and the "you" highlight compares login to display name, so it never highlights.
- Duplicate purchases (possible in Collectibles Shop) inflate counts.
