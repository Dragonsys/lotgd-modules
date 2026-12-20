# The Dark Tower

`classic-lotgd/thedarktower.php` · **Category:** Miscellaneous · **Version:** 1.0 · **Author:** chz160
**Requires:** None
**Source:** lotgd-archivist/LotGD_Mod_TheDarkTower

## Summary
A tiny Stephen King "Dark Tower" joke: it gives an existing account with login "The Dark Man" a new random alias of Randall Flagg (The Walkin' Dude, The Man in Black, Marten Broadcloak, etc.) on every new day.

## Resurrection compatibility
**Not planned for conversion.** A joke that renames one account with the login "The Dark Man"; it does nothing for other servers.

## What it does
- On each player's new day, picks one of 33 names at random and sets the `name` of the account whose login is `The Dark Man` to it.
- The admin must create that account (login exactly "The Dark Man") themselves; nothing else is set up.

## Settings
None.

## Player preferences
None (an empty "The Dark Tower Preferences" title only).

## Hooks
- `newday` – renames the "The Dark Man" account.

## Database & files
Updates `accounts.name`. Helper file `modules/thedarktower/randallflagg.php` holds the name list and the update.

## Notes
- The hook fires on every player's new day, not once per game day, so the name changes many times a day on a busy server. A commented-out `newday-runonce` hook shows the intended alternative.
- The name is put into SQL unescaped; "Walter o'Dim" contains an apostrophe, so that pick causes an SQL error and the rename is skipped.
- The new name replaces the whole `name` field, so any title prefix on that account is lost; `ctitle`/`title` are not changed.
- Some list entries ("In The Stand", "In other works") look like section headings copied from a wiki rather than aliases.
