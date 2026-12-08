# Commentary Commands: Flavour Text

`improbable-island/modules/commentarycommands_flavour.php` · **Category:** Commentary Commands · **Version:** 2010-07-23 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Adds joke and "look at" text commands to chat: typing certain words as a commentary command shows a private flavour message instead of posting.

## What it does
When a player enters a commentary command containing one of these words, a message is shown to that player only and the command is marked processed:
- Anywhere: `PUMPKIN`, `PAUSE`, `SAVE`, `LOAD`, `EJECT` (retro game jokes).
- `village-Human` (NewHome): `MUSEUM`, `TRAINING`.
- `village-Kittymorph`: `MAIKO` or `COOKERY`.
- `village`: `ROCK`, `PUB` / `SPIDERKITTY` / `PRANCING`.
- `village-Midget`: `SKUNK`, `SKRONKY`.
Each village also matches its `_aux` section.

## Settings
None.

## Player preferences
None.

## Hooks
- `commentarycommand` (priority 100) – matches the words and prints the text.

## Database & files
None.

## Notes
- Needs Improbable Island's commentary command system (the `commentarycommand` hook with `command`, `section` and `processed` args); stock 1.1.x has no such hook.
- Matches are substring matches, so any command containing e.g. "SAVE" or "ROCK" triggers the text.
