# Rasse - Morph

`classic-lotgd/racemorph.php` · **Category:** Rassen · **Version:** 1.0 · **Author:** Basilius Sauter
**Requires:** None (the village needs `cities`; see Notes about `raceelf`)
**Source:** Races__racemorph.zip from dragonprime-reborn.ca

## Summary
A German-language race of hardy "Morphs" from a miserable slum town, Jahkt Sadal, with extra max HP and a short regeneration buff. Same author and structure as `racelilty`, including the same new-day crash bug.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** always offered. Sets the `cities` home city; brand-new characters are moved there.
- **Setrace:** permanently +5 max hit points each time the race is chosen.
- **New day:** "Vitale Morphkraft" buff, regenerates 0.5 HP per round for 20 rounds (PvP and training).
- **Mine:** `minedeathchance`% (default 80).
- **Character stats:** "Race: Morph".
- **Village (with `cities`):** grim slum text in German, "seufzt" (sighs) say line, chat section `village-Morph`, stables unblocked, standard travel links.
- Uninstall moves residents to the capital and resets Morphs to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name of the city | Jahkt Sadal |
| minedeathchance | Morphs die in the mine (%) | 80 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection, +5 max HP, home city.
- `newday` — regeneration buff.
- `charstats`, `raceminedeath`, `racenames`.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — the village.

## Database & files
No tables.

## Notes
- **Bug:** `newday` calls `raceelf_checkcity()` instead of `racemorph_checkcity()`; a fatal "undefined function" error if `raceelf` is not loaded in that request.
- The default village name contains a space and is used unencoded in travel URLs; SQL is unescaped.
- German text is stored in ISO-8859-1.
