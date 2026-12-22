# Race - Greedy Barbarian

`classic-lotgd/racegreedy_barbarian.php` · **Category:** Races · **Version:** 1.1 · **Author:** Magic based on Barbarian by Chris Vorndran
**Requires:** None (the village needs `cities`; the bar uses `drinks`)
**Source:** Races__racegreedy_barbarian.zip from dragonprime-reborn.ca

## Summary
A Barbarian variant that earns extra forest experience and has its own sky city (Hrothgar by default) with a "Misty Cloud" ale bar. The gold setting's default actually halves creature gold.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 5). The description says "Male Specific" but there is no sex check. Sets the `cities` home city to the barbarian village and moves the player there.
- **Forest fights:** creature experience ×`exp`% (default 130%) and creature gold ×`gold`% (default 50%, i.e. half gold, even though the setting's range is 100-200).
- **Mine:** `minedeathchance`% (default 25) chance to die, with a custom escape message.
- **Character stats:** "Race: Greedy Barbarian".
- No combat buff.
- **Village (with `cities`):** "City in the Sky" text, "boasts" say line, navs renamed "Valhalla Gates", "Grounds of Valor", "Axe and Hammer", "Nectar Fields"; chat section `village-Greedy Barbarian`.
- **The Misty Cloud:** a village nav (`runmodule.php?module=racegreedy_barbarian&op=ale`) to an ale bar run by "Arthas". It fires the `ale` hook so `drinks` can list drinks; only drinks with the `served` drink pref are allowed, and bar texts/names are re-themed.
- **Travel:** standard safer/more dangerous travel and superuser links (not translated).

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance to die in the mine (0-100) | 25 |
| mindk | Dragon kills needed before the race is available | 5 |
| villagename | Name of the Greedy Barbarian village | Hrothgar |
| exp | Extra experience (%) (100-200) | 130 |
| gold | Gold multiplier (%) (100-200) | 50 |

## Player preferences
None.

**prefs-drinks** (per drink):

| Preference | Description | Default |
|---|---|---|
| served | Is this drink served in the barbarian inn | 1 |

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `creatureencounter` — exp and gold multipliers, home-city check.
- `charstats` — race line.
- `raceminedeath` — mine death chance.
- `villagetext`, `village`, `travel`, `validlocation`, `validforestloc`, `moderate` — the village and bar nav.
- `drinks-text`, `drinks-check` — re-theme and filter the drinks bar.
- `changesetting` — follow a village rename.
- `racenames` — registers "Greedy Barbarian".
- Fires `ale` on the bar page.

## Database & files
No tables. Updates `accounts` and `module_userprefs`.

## Notes
- The source file uses old Mac (CR-only) line endings.
- Uninstall resets `race=' Greedy Barbarian'` (leading space), so players' races are not reset in the database.
- The race name contains a space and is used unencoded in the `setrace` URL; city names are also unencoded in travel URLs and unescaped in SQL.
- `changesetting` reacts to any module's `villagename` change, not just its own.
- The run function adds a "Return to the Lodge" nav after the bar page's `page_footer()`; it is leftover code.
