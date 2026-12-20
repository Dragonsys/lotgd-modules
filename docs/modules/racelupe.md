# Race - Lupine

`classic-lotgd/racelupe.php` · **Category:** Races · **Version:** 1.0 · **Author:** Rowne Mastaile
**Requires:** None (the village needs `cities`; the "spirit ride home" needs a one-line edit to `worldmap.php`/`cities.php`)
**Source:** Races__racelupe-098.zip from dragonprime-reborn.ca

## Summary
A wolf-folk race with a tribal encampment village (Thundarulf), a short daily ancestral-spirits combat buff, and an optional "spirit ride" that teleports the player home at the cost of all HP and turns.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** always offered. Sets the `cities` home city and moves the player there.
- **New day:** "Ancestral Spirits" buff, attack and defense ×1.4 for 5 rounds (survives new day). The turn breakdown shows "Race (Lupine): 1" but no turn is added.
- **Spirit ride home:** on pages that fire the custom `lupehome` hook, a Lupine with at least 2 HP gets a "To my home..." nav. It sets HP to 1 and forest fights to 0, then offers a link to `cities` travel to Thundarulf. Per `modules/racelupe/installation.txt`, add `modulehook("lupehome");` in `modules/worldmap.php` after the superuser "New Day" nav block (or a suitable spot in `cities.php`).
- **Mine:** `minedeathchance`% (default 90).
- **Character stats:** "Race: Lupine".
- **Village (with `cities`):** encampment text with totem pole and sundial, "Encampment Boundary" gate nav, chat section `village-Lupine`; stables unblocked and re-themed as "Silent Mountain's Companions"; registered as a stable location; standard travel links.
- Uninstall moves residents to the capital and resets Lupines to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Lupine village | Thundarulf |
| minedeathchance | Chance for Lupines to die in the mine (0-100) | 90 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — spirits buff.
- `lupehome` — spirit-ride nav (custom hook).
- `charstats`, `raceminedeath`.
- `villagetext`, `travel`, `validlocation`, `moderate`, `changesetting` — the village.
- `stabletext`, `stablelocs` — village stable.

## Database & files
No tables. `modules/racelupe/installation.txt` holds the core edit.

## Notes
- The spirit ride's travel link hard-codes `city=Thundarulf`, so it breaks if the village is renamed.
- `allowanonymous` is set although nothing needs it; an anonymous hit on the run page only changes an empty session.
- The buff's wear-off message ("You stop puking your guts up") does not match the buff, and its schema is `racelupe` instead of `module-racelupe`.
- No `racenames` hook. Village names unescaped in SQL and unencoded in travel URLs.
