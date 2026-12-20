# Die Wolkeninsel

`classic-lotgd/wolkeninsel.php` · **Category:** Burg · **Version:** 1.0 · **Author:** Apollon und BansheeElhayn
**Requires:** burg 1.2
**Source:** Burgpack.zip from dragonprime-reborn.ca

## Summary
German-language role-play location for Apollon's castle (`burg`) pack: a castle garden leading to a misty "cloud island" with a pavilion and a chat area reserved for in-character talk.

## Resurrection compatibility
**Not planned for conversion.** The German version of `cloud`, the English cloud island.

## What it does
- Adds "In den Burggarten" to the castle and a description line about the garden to the castle text.
- **Castle garden**: a walk along the pond with one of ten random scenery texts. Hidden "role-play rewards": 2 in 10 give +1 charm, 1 in 10 multiplies current hitpoints by 1.01.
- **Cloud island** ("Weiter"): description of the island and a commentary area (section `wolkeninsel`, "Hier flüstern"), with a reminder that it is in-character only. Link back to the castle courtyard.

## Settings
None.

## Player preferences
None.

## Hooks
- `burg`: garden link in the castle.
- `burg_beschreibung`: garden description in the castle text.
- `moderate`: adds the `wolkeninsel` commentary section.

## Database & files
None (commentary only).

## Notes
- The charm reward has no daily limit; walking garden -> island -> castle -> garden repeatedly lets players farm charm (20% per walk). The hitpoint bonus can also raise hitpoints above maximum.
- The island page calls `page_header()` twice and `page_footer()` inside the branch, with a second unreachable `page_footer()` after it; `require_once "common.php"` inside the run function is unnecessary.
