# Städtegärten (City Gardens)

`classic-lotgd/citygardens.php` · **Category:** Garten · **Version:** 1.0 · **Author:** Daisuke; texts by Daisuke, Lucia and Moschus
**Requires:** cities 1.0, racedwarf 1.0, raceelf 1.0, racehuman 1.0, racetroll 1.0
**Source:** lotgd-archivist/1.x_modules (anpera)

## Summary
Adds one extra chat area to the gardens in each race city and the capital. German-language texts; purely a roleplay/commentary module.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving the city gardens commentary out of the conversion.

## What it does
- In the gardens (`gardens.php`) a nav under "Herumlaufen" (walk around) appears, depending on the city the player is in:
  - Dwarf city: **Zwerggarten** (dwarf garden).
  - Elf city: **romantischer See** (romantic lake).
  - Human city: **romantischer Garten** (romantic garden).
  - Troll city: **die Sumpfgärten** (the swamp gardens).
  - Capital: **japanischer Garten** (Japanese garden).
- Each page shows a short German description and a commentary area (20 lines, talk verb "flüstert" / whispers), with navs back to the gardens and the village.
- City names are read from each race module's `villagename` setting; the capital from the core `villagename` setting.

## Settings
None.

## Player preferences
None.

## Hooks
- `gardens` – adds the city-specific garden nav.

## Database & files
Uses core `commentary` with the section names `dwa`, `elf`, `hum`, `tro` and `cap`.

## Notes
- The file is Latin-1 encoded (umlauts in nav and text); on a UTF-8 server the German characters display wrongly unless the file is converted.
- The capital check compares the location with a boolean (`$capital`); it works by PHP loose comparison but is fragile.
- The short commentary section names (`elf`, `cap` etc.) could clash with other modules using the same names.
- Text has a stray `` `E `` colour code in the Japanese garden.
