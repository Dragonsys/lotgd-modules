# Race - Dwarf

`modules/racedwarf.php` · **Category:** Races · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None (city features need `cities`; the ale bar uses `drinks`)

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
The core Dwarf player race. Dwarves find more gold, rarely die in the mine, and (with `cities`) have their own underground village, Qexelcrag, with an ale bar and a beast-selling mercenary camp.

## What it does
- **Race choice:** always offered. Choosing it sets the `cities` home city to the dwarven village; new characters start there.
- **Gold:** creature gold ×1.2.
- **Mine:** `minedeathchance`% (default 5) chance to die in the mine.
- No combat buff.
- **Village (with `cities`):** custom cavern description, clock/calendar text, nav section names ("Ale Square", "Ancient Treasures", "Th' Arena", "A Bestiarium") and its own chat section `village-Dwarf`. Registered as a valid location and forest location and in the moderation list.
- **Travel:** from the capital it is "Safer Travel"; from other towns "More Dangerous Travel". Superusers with Edit Users get a direct nav.
- **Great Kegs of Ale:** a village nav to an ale bar run by "Gargoyle". Drinks from the `drinks` module are served only if their `servedkeg` drink pref is set; the bar text and names are replaced.
- **Bestiarium:** the mercenary camp is re-themed and its healer is removed. On install a "Grizzly Bear" companion (4 gems, 600 gold, defensive) is added to the companions table for this village.
- `moons` shows no moons in this village.
- On uninstall all Dwarves are reset to "unknown" race.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the dwarven village | Qexelcrag |
| minedeathchance | Chance for Dwarves to die in the mine | 5 |

## Player preferences
None.

**prefs-drinks** (per drink):

| Preference | Description | Default |
|---|---|---|
| servedkeg | Is this drink served in the dwarven inn | 0 |

## Hooks
- `chooserace`, `setrace` — race selection and home city.
- `creatureencounter` — +20% creature gold, fixes home city.
- `raceminedeath` — mine death chance.
- `villagetext` — dwarven village text and names.
- `village` — adds the ale nav.
- `travel` — travel navs.
- `validlocation`, `validforestloc`, `moderate`, `camplocs` — register the village.
- `drinks-text`, `drinks-check` — re-theme and filter the drinks bar.
- `mercenarycamptext` — re-theme the camp, block healing.
- `changesetting` — follow a rename of the village.
- `racenames` — registers "Dwarf".
- Fires `ale` on the ale page for drink modules.

## Database & files
- Inserts a "Grizzly Bear" row into `companions` on install (if none exists).
- Uninstall and rename update `accounts` and `module_userprefs`.

## Notes
- Uninstall moves players from the dwarf village to `get_module_setting("villagename","racedwarf")`, which is the dwarf village itself, so nobody is actually moved out.
- The companion UPDATEs (rename and uninstall) use a `location` column, but the insert uses `companionlocation`; the rename SQL is also missing a closing quote. These queries fail.
- Uninstall SQL uses village names without escaping.
