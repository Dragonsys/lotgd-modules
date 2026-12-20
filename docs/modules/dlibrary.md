# Dragon Egg Library

`classic-lotgd/dlibrary.php` · **Category:** Dragon Expansion · **Version:** 1.0 · **Author:** DaveS
**Requires:** dragoneggs 1.0
**Source:** dragoneggs0.zip from dragonprime-reborn.ca

## Summary
Part of the Dragon Eggs expansion: a library that shows which town locations are open for dragon-egg research today and a "wall" of the allies players have met. If a separate `library` module is installed it becomes a branch of that library instead.

## What it does
- Only for players with at least the `dragoneggs` module's `mindk` dragon kills.
- Without the `library` module: a "Dragon Egg Library" nav in the tavern section of the village in `libraryloc`.
- With the `library` module: a "Dragon Egg Basics" branch link on the library entrance page.
- The page shows a bulletin listing the locations (healer, bank, inn, jail, docks, etc.) currently open for dragon-egg research, based on the `dragoneggs` module's `<place>open`, `<place>min` and `<place>lodge` settings.
- "Examine the Wall" (when at least one ally has been met) shows short bios of the allies that have been encountered by anyone on the server (Emily Ratcliff, Rex the Dog, Allan the Researcher, and nine others). These flags are set by the `dragoneggs` module.

## Settings
| Setting | Description | Default |
|---|---|---|
| libraryloc | Location of the Dragon Egg Library | Main village name |
| ally1–ally12 | Has someone encountered Emily Ratcliff / Rex the Dog / Allan the Researcher / Zithria the Gypsy / Graveyard Greg / Andy Arrow / Ryan Dean / Sir Tarascon / Boulder Billings / Jack DeQuin / Spot the Stray / Professor Ottoman? | 0 |

## Player preferences
None.

## Hooks
- `village` – library nav (no `library` module).
- `footer-library` – branch link (only registered if `library` was active when this module was installed).

## Database & files
None.

## Notes
- If `library` is activated after this module was installed, the `footer-library` hook is not registered until reinstall.
- The main village name is always appended to the open list, so the "no additional locations" message can never appear.
