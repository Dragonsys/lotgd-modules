# Specialty System - toad

`classic-lotgd/specialtysystem_toad.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An unfinished, developer-only prototype of toad summoning for the Shinobi Legends specialty system. Its fight navs are only shown to account id 7, and only one summon is implemented. Not useful on another server; the later `specialtysystem_kekkei_genkai_sage` module covers toad summoning.

## Resurrection compatibility
**Not planned for conversion.** It is an unfinished developer-only prototype for a system that is not planned.

## What it does
- Registered as hidden "Toad Contracts" (DK minimum -1, `noaddskillpoints`).
- For account id 7 only, with more than 4 chakra, it shows "Animal Summonings": Gamakichi (1), Gamatatsu (1), Gamabushi (3), Gamabunta (15).
- Only Gamakichi is implemented: a companion with level attack/defence and level×10 + 3×DK HP that leaves after the fight.

## Settings
None.

## Player preferences
None.

## Hooks
- `specialtysystem-register` – registers the hidden record.

## Database & files
Uses the core's `specialtysystem` table. No files.

## Notes
- The account id 7 check is hard-coded; everyone else sees nothing.
- Choosing Gamatatsu, Gamabushi or Gamabunta calls `apply_companion()` with an undefined `$comp`, giving a broken companion and PHP warnings.
- The file starts with a space before `<?php`, which outputs a stray character whenever it is loaded and can cause "headers already sent" warnings.
- `abilities` is passed serialized, unlike other companion code.
