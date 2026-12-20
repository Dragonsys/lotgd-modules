# Title Filter at Creation

`classic-lotgd/createfiltertitle.php` · **Category:** Administrative · **Version:** 0.1 · **Author:** dying
**Requires:** None

## Summary
Blocks new character names that start or end with a dragon-kill title (e.g. "Farmboy", "Knight"), so players cannot fake a title in their name.

## What it does
On character creation, every male and female title in the `titles` table is compared (spaces removed, case-insensitive) with the start and end of the requested name. Any match blocks creation with the message "Your name contains the in-game title "X"." (one line per matching title).

## Settings
None.

## Player preferences
None.

## Hooks
- `check-create` – validates the new name against titles.

## Database & files
None; reads the core `titles` table.

## Notes
- Titles are inserted into the regular expressions without `preg_quote()`, so titles containing regex characters (such as `.`, `(`, `?`) can match wrongly or cause regex errors, and an empty title would block every name.
- Short titles also block ordinary names that happen to begin or end with the same letters.
