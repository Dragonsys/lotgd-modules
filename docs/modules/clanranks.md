# Clan Ranks

`classic-lotgd/clanranks.php` · **Category:** Clan · **Version:** 1.01 · **Author:** Oliver Brendel
**Requires:** None (core 1.1.1+ `clanranks` hook)
**Source:** Clans__clanranks1.zip from dragonprime-reborn.ca

## Summary
Lets each clan define its own rank titles, up to 30 numbered ranks, instead of the fixed Applicant / Member / Officer / Leader / Founder names.

## What it does
- Hooks the core `clanranks` hook, which supplies the list of rank names used by the clan hall (membership list, promote/demote). The module returns the default ranks merged with the clan's custom titles, sorted by number, so extra ranks appear between the built-in ones.
- **Clan hall** (main page): members get "View titles of '<clan>'" (a table of rank numbers and names). Leaders (rank above Officer) get "Clan Ranks Editor".
- **Editor**: list of ranks with Edit/Delete links and "Add a Title". Adding picks a rank number 1–30 and a title; if the number is taken, it offers to overwrite. Built-in ranks fall back to their default name if their custom title is deleted.
- Help text: one title per number; with gaps, a player gets the title for the highest defined rank at or below their own number.

## Settings
None (the settings/prefs blocks in the source are commented out).

## Player preferences
None.

## Hooks
- `clanranks` (priority 50): adds navs and replaces the rank list with the clan's titles.

## Database & files
No tables. Titles are stored in `module_objprefs` with objtype `clanranks_title`, objid = rank number, setting = clan id. Helper functions in `modules/clanranks/func.php` (identical copy in `modules/clanranks/clanranks/`).

## Notes
- Both files open with the short tag `<?`; on servers with `short_open_tag` off (the production default) the code is printed instead of run. Change to `<?php`.
- Uses `each()` (removed in PHP 8).
- The rank number submitted in the add form is a POST field and is not range-checked server-side.
- The "View titles" link takes a `clanid` from the link, so it only ever shows the player's own clan in normal play.
