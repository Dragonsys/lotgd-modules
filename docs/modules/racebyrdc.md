# Race - Byrd (city)

`classic-lotgd/racebyrdc.php` · **Category:** Races · **Version:** 1.03 · **Author:** Enhas
**Requires:** None (village needs `cities`)
**Source:** Races__racebyrdc.zip from dragonprime-reborn.ca

## Summary
The Byrd race (pet Hawk minion, more attack, less defense) with its own treetop village, Neergreve, and a temple where players buy short attack buffs. Same race as `racebyrd`, which instead lives in the Elf village; enable only one of the two.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The race it adds cannot be played here: once a player picks it, the new day stops working. The module puts a non-bundled race into `accounts.race` through `chooserace`/`setrace`, and the check at `lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source (`resurrection_newday_validate()`) throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered with at least `mindk` dragon kills (default 3). With `cities`, home city becomes Neergreve; new characters (age 0) are moved there.
- **Combat:** identical to `racebyrd` — each new day a permanent "Byrd's Hawk" buff (minion hitting 0 to 1+ceil(level/3), attack ×1.2, defense ×0.85, enemies deal 10% more damage); in PvP the defender's Hawk attacks the attacker and the defender gets +20% attack, −15% defense, −10% HP (stripped after PvP).
- **Mine:** `minedeathchance`% (70).
- **Village (with `cities`):** "Aerial city" text with Azan's statue, carved clock and calendar, "chants" sayline, navs "The World Below", "Terrace of Trial", "Alley of Azan", "Back Streets", chat section `village-Byrd`; travel navs, valid location/forest location, moderation.
- **Azan's Temple** (village market section, any race): pay `tributecost` × level gold (default 5 × level) up to `maxtribute` times a day (default 3). Each payment gives "Azan's Blessing": attack ×(1.05 + level/100) for level+5 rounds. A new tribute replaces the previous blessing rather than stacking. `tributetoday` resets each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Byrds to die in the mine | 70 |
| villagename | Name for the Byrd city | Neergreve |
| mindk | Dragon kills needed before the race is available | 3 |
| tributecost | Tribute cost per player level | 5 |
| maxtribute | Maximum tributes per day (1–10) | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tributetoday | Number of tributes paid today | 0 |

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — resets tribute count, Hawk buff, fixes home city.
- `pvpadjust`, `adjuststats`, `battle-victory`, `battle-defeat` — PvP Hawk and stat changes.
- `raceminedeath`, `charstats`, `racenames` — mine and race display.
- `villagetext`, `village`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — village and temple nav.

## Database & files
None. Uninstall/rename update `accounts` and `cities` prefs.

## Notes
- Both this module and `racebyrd` register the race name "Byrd"; running both shows two Byrd choices with conflicting home cities.
- `changesetting` and uninstall SQL do not escape village names.
- Same stray backtick at the end of the setrace text as `racebyrd`.
