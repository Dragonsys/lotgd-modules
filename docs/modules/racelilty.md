# Rasse - Lilty

`modules/racelilty.php` · **Category:** Rassen · **Version:** 1.0 · **Author:** Basilius Sauter
**Requires:** None (the village needs `cities`; see Notes about `raceelf`)
**Source:** Races__racelilty.zip from dragonprime-reborn.ca

## Summary
A German-language race of lance-wielding Lilty (from Final Fantasy Crystal Chronicles) with their own capital, Altamira. All player texts are in German. The new-day hook calls a function from `raceelf` and crashes if that module is not loaded.

## What it does
- **Race choice:** always offered ("grew up in Altamira, trained with lances"). Sets the `cities` home city; brand-new characters are moved there.
- **Setrace:** permanently +1 attack each time the race is chosen.
- **New day:** "Schwäche der Lilty" (Lilty weakness) buff, attack ×0.9 for 30 rounds (PvP and training).
- **Mine:** `minedeathchance`% (default 80).
- **Character stats:** "Race: Lilty".
- **Village (with `cities`):** busy capital with royal guard and palace clock (German texts), "spricht" say line, chat section `village-Lilty`, stables unblocked, standard travel links.
- Uninstall moves residents to the capital and resets Liltys to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name of the city | Altamira |
| minedeathchance | Liltys die in the mine (%) | 80 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection, +1 attack, home city.
- `newday` — weakness buff.
- `charstats`, `raceminedeath`, `racenames`.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — the village.

## Database & files
No tables.

## Notes
- **Bug:** `newday` calls `raceelf_checkcity()` instead of `racelilty_checkcity()`. If `raceelf` is not loaded in that request this is a fatal "undefined function" error on every Lilty new day; if it is, it does nothing for Liltys.
- German text is stored in ISO-8859-1 (umlauts show as broken characters on a UTF-8 server).
- Village names in SQL and travel URLs are unescaped/unencoded.
