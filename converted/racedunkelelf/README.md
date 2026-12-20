# Race - Dark Elf

`racedunkelelf.php` · **Category:** Races · **Version:** 2.0.1 · **Author:** Eliwood

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds the race **Dark Elf** to the game's race choice. A Dark Elf gets the buff "Dark Elf Abilities" on every new day: extra attack and extra defense of 1 plus a seventh of the player's level (rounded down), for the whole day, also in PvP and with the master.
Dark Elves also face a higher chance of dying in the mine (a setting; the mine is a game feature).
The module was translated from German. The original's German support notes carry personal e-mail addresses, so they are not staged.

## Installing on Resurrection
1. Unzip `racedunkelelf.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `racedunkelelf.php` in `modules/` and this README in `docs/racedunkelelf/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `racedunkelelf` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'racedunkelelf'` to `resurrection_bundled_modules()` and
   `'racedunkelelf' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance in percent that a Dark Elf dies in the mine | 90 |

## Changes from the original
- Version raised from 1.5 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/racedunkelelf/racedunkelelf.zip>). Nothing else changed from the tested 2.0.
- **Renamed from `raceDunkelelf` to `racedunkelelf`:** the game wants module names in lower case. The race is called "Dark Elf" (the original "Dunkelelf") and the module "Race - Dark Elf".
- Version raised from 1.5 to 2.0 when it is shipped, the download link blanked, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- **Translated from German into English:** the race name, the description on the race choice page, the text on becoming a Dark Elf, the buff's name and the setting label. The file is saved as UTF-8 (the original was Latin-1).
- The race is offered through the game's own race choice: the description is followed by the game's race button (`resurrection_race_form()`); the original printed its own links. The race name is written the way the game expects (1 to 25 characters).
- Dropped: the Dark Elf village ("Ositia"), its setting and texts, the hooks that put the race into a city (`validlocation`, `moderate`, `stablelocs`, `travel`, `villagetext`, `village`, `changesetting`) and the race line on the character panel (the game shows the race itself).
  These need the Cities module, which this game does not have. A Dark Elf starts in the game's village.
- Uninstalling puts every Dark Elf back to "no race", so they choose again at their next new day (the SQL uses bound values).
- The mine chance reads the setting as a whole number.

## Limits on Resurrection
- Only the race part works; there is no Dark Elf city, stable or travel.

## Original
The unconverted module and its documentation: [`classic-lotgd/raceDunkelelf.php`](../../classic-lotgd/raceDunkelelf.php),
[`docs/modules/raceDunkelelf.md`](../../docs/modules/raceDunkelelf.md).
