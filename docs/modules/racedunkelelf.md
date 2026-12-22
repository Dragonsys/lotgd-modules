# Race - Dunkelelf

`classic-lotgd/raceDunkelelf.php` · **Category:** Races · **Version:** 1.5 · **Author:** Eliwood
**Requires:** None
**Source:** lotgd-archivist/0.9.7_anpera_archive (from Rassen.zip)

## Summary
Adds the playable race "Dunkelelf" (dark elf) with its own home village, Ositia by default. Dark elves get a small permanent attack and defence bonus that grows with level. Player-facing text is mostly German.

## Resurrection compatibility
**Not started.** It is to be rewritten on Resurrection Enhanced's shared race helper (issue #221); the earlier conversion was removed.

## What it does
- **Race choice** (new character / race reset): offers "Dunkelelf". The German blurb says the player grew up in the dark forest of the race's city and learned to despise and murder elves.
- **On choosing**: a message about knowing the darkest techniques. With the `cities` module active, the player's home city is set to the race village, and brand-new characters start there and are recorded as that city's newest resident.
- **Every new day**: applies the permanent buff "Dunkelelfische Fähigkeiten" (dark-elf abilities): attack and defence each raised by 1 + floor(level / 7) points. It works in PvP and in training. The home city is also corrected if it was changed.
- **Mines**: sets the chance of dying in a mine cave-in to `minedeathchance` (default 90%, like core humans).
- **Village** (with `cities`): the race village gets its own German description, clock and calendar text, a "City Gates" (Stadttore) nav heading, and the stables are renamed "Bertold's Bestiary" with their own English texts (copied from the core race modules).
- **Travel** (`cities`): "Go to <city>" under safe travel from the capital, dangerous travel from elsewhere, plus a superuser link.
- **Character stats**: shows the race under Vital Info.
- **Uninstall**: moves everyone in the race village back to the capital and resets every Dunkelelf to "unknown" race so they choose again.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name of the Dunkelelf village | Ositia |
| minedeathchance | Chance for a Dunkelelf to die in the mine (0–100) | 90 |

## Player preferences
None.

## Hooks
- `chooserace` – race link and blurb on the race selection page.
- `setrace` – welcome text, sets home city / start location.
- `newday` – fixes home city, applies the racial buff.
- `villagetext` – replaces the village texts in the race city.
- `stabletext` – Bertold's Bestiary texts in the race city.
- `travel` – travel navs to the race city.
- `charstats` – race line in Vital Info.
- `validlocation`, `validforestloc` – registers the city as a valid location.
- `moderate` – adds the city's commentary section to moderation.
- `changesetting` – when `villagename` is renamed, moves players and `cities` home-city prefs to the new name.
- `raceminedeath` – mine death chance.
- `stablelocs` – lists the city for mount locations.
- `racenames` – registers the race name.

## Database & files
No tables. Updates `accounts.location`/`race` on uninstall and rename, and `cities` home-city prefs.

## Notes
- Written for the 1.x module API despite coming from the 0.9.7 archive. Works best with `cities` active; without it the village and travel parts do nothing.
- The village description hardcodes "Ositia" after the first `%s`, so renaming the village leaves the old name in the text.
- The `villagename` value is put into SQL unescaped on rename/uninstall; a name with an apostrophe breaks those queries (admin-only).
- German text contains Latin-1 umlauts, which show garbled on a UTF-8 server.
