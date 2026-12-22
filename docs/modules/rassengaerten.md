# Gaerten der Rassen

`classic-lotgd/rassengaerten.php` · **Category:** gardens · **Version:** 1.0 · **Author:** Apollon
**Requires:** None
**Source:** rassengaerten.zip from dragonprime-reborn.ca

## Summary
A German-language module meant to add race-only roleplay gardens (Elves, Humans, Dwarves, Trolls, Dark Elves) to the Gardens, each with its own description and commentary. As shipped it does not work: install always fails and the garden links point to non-existent modules.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

**Works on Resurrection v1.1.0, with one part lost.** The Dark Elf garden is for a race that cannot exist; the four bundled-race gardens work. Details: Dark Elf is not a bundled race (lib/newday_daily.php:96-97), so that one garden is unreachable; Elf/Human/Dwarf/Troll gardens are fine. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does (as intended)
- In the Gardens, a link per race garden is shown in the village configured for it.
- Each garden page shows a German description and a commentary area (section named after the garden), and is only open to players of that race; others get "Sorry, this garden is only for …".
- When a village is renamed, the garden locations follow it.

## Settings
| Setting | Description | Default |
|---|---|---|
| garten1 | Name of the Elf garden | Garten der singenden Waelder |
| garten11 | Village for the Elf garden | main village |
| garten2 | Name of the Human garden | Stadtpark |
| garten22 | Village for the Human garden | main village |
| garten3 | Name of the Dwarf garden | Garten der klingenden Edelsteine |
| garten33 | Village for the Dwarf garden | main village |
| garten4 | Name of the Troll garden | Garten der tiefen Schlammloecher |
| garten44 | Village for the Troll garden | main village |
| garten5 | Name of the Dark Elf garden | Garten der dunklen Schatten |
| agarten55 | Village for the Dark Elf garden | main village |

## Player preferences
None.

## Hooks
- `gardens` — garden links.
- `changesetting` — follows village renames.

## Database & files
Uses core commentary. `modules/rassengaerten/Rassegaerten.txt` is a short German note saying the module can be extended to more races and asking for change notices by mail.

## Notes
- **Does not install:** `rassengaerten_install()` returns `false`, so the module manager reports failure.
- **Links are wrong:** the garden navs point to `runmodule.php?module=1garten` … `5garten` instead of `module=rassengaerten&op=1garten`, so they lead nowhere.
- Race checks compare against lowercase `elf`, `human`, `dwarf`, `troll`, `darkelf`; core races are capitalised (`Elf`, `Human`, …), so even with fixed links everyone would be refused.
- The Dark Elf location setting is named `agarten55` but the code reads `garten55`.
- The "not allowed" branch outputs text without calling `page_header()`.
