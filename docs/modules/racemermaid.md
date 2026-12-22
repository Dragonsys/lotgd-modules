# Race - Mermaid

`classic-lotgd/racemermaid.php` · **Category:** Races · **Version:** 1.1 · **Author:** Adam Churchill
**Requires:** None (the village needs `cities`; see Notes about `racehuman`)
**Source:** Races__racemermaid1.1.zip from dragonprime-reborn.ca

## Summary
An undersea Mermaid race (a reskin of the core Human race) with its own city, Atlantis, and a Sea Witch stable. It is meant to trade forest fights for +15% experience, but the experience bonus never fires, so as written it only loses 2 forest fights a day.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The race it adds cannot be played here: once a player picks it, the new day stops working. The module puts a non-bundled race into `accounts.race` through `chooserace`/`setrace`, and the check at `lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source (`resurrection_newday_validate()`) throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** always offered to both sexes (advertised as "EXP hounds only"). For non-male players, setrace shows the race text and sets the `cities` home city (brand-new characters are moved there); for male players setrace does nothing, though the race is still set.
- **New day:** -2 forest fights (the turn breakdown says -1).
- **Experience:** code for creature exp ×1.15 exists, but the `creatureencounter` hook is never registered.
- **Mine:** `minedeathchance`% (default 90).
- **Character stats:** "Race: Mermaid".
- **Village (with `cities`):** underwater city text, sea-witch clock, "sings" say line, "Whirlpools" gate nav, chat section `village-Mermaid`; stables unblocked and re-themed as "The Sea Witch's Bestiary"; registered as a stable location ("The Ocean of ..."); standard travel links.
- Uninstall moves residents to the capital and resets Mermaids to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Mermaid village | Atlantis |
| minedeathchance | Chance for Mermaids to die in the mine (0-100) | 90 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — turn penalty.
- `charstats`, `raceminedeath`, `racenames`.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — the village.
- `stabletext`, `stablelocs` — village stable.

## Database & files
No tables. `modules/racemermaid/readme.txt` is a short changelog.

## Notes
- **Bug:** `newday` calls `racehuman_checkcity()`. If `racehuman` is not loaded in that request this is a fatal "undefined function" error on every Mermaid new day.
- **Bug:** `creatureencounter` is not registered in install, so the advertised experience bonus never applies.
- The chooserace `<a>` tag is never closed. Village names in uninstall SQL and travel URLs are unescaped/unencoded.
