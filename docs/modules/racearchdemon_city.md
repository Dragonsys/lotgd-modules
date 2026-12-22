# Race - Archdemon

`classic-lotgd/racearchdemon_city.php` · **Category:** RPGSL · **Version:** 1.04 · **Author:** RPGSL
**Requires:** alignment 1.6, racevamp 1.1 (install also accepts `racedemon` instead of `racevamp`)
**Source:** Races__racearchdemon_city.zip from dragonprime-reborn.ca

## Summary
A high-level "evil" race with its own village (Vicus Nefastus). Archdemons get a demon minion, random healing, charm and hitpoint bonuses on new days, all tied to staying at low (evil) alignment. Optionally costs donation points. It mirrors `racearchangel_city`.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The new race and its village are no use here, because the new day refuses that race. It sets `accounts.race` to a non-bundled race, and `resurrection_newday_validate()` throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source).

## What it does
- **Install:** refuses unless `racevamp` or `racedemon` is installed and `alignment` is active.
- **Race choice:** offered with at least `mindk` dragon kills (default 20), `cost` unspent donation points (default 0) and alignment at most `maxal` (default 33). Choosing it deducts `cost` donation points; with `cities` the home city and location become the Archdemon village.
- **New day:**
  - If alignment is above `maxal` and `candemote` is on, the player is demoted to Demon (if `racedemon` is active) or Vampire, and gets no other benefits that day.
  - `charmchance`% (33) to gain `charmgain` charm (1).
  - If `hasminion` is on, a permanent "Winged Demonspawn" minion hits for 0 to 2+floor(level/2) per round (not in PvP or training).
  - If alignment is at most `maxaltemphp` (33): extra hitpoints for the day of a random 1–100% of max HP plus a favor bonus (favor/10000, capped at `usefavorbonus`%), capped at `maxtemphpbonus`% (14.5), so in practice nearly always the full cap. If alignment is also at most `maxalpermhp` (2) and `permhpallowed` is on, `permhpchance`% (12) to gain `permhpbonus` (1) permanent max HP.
- **Every page:** if `canheal` is on, about (level+1) in 200 chance to heal 2 to level×2.5 HP when injured (can exceed max HP).
- **Mine:** `minedeathchance`% (50) death chance.
- **Village (with `cities`):** sulphur-and-brimstone village text, "wails" sayline, chat section `village-Archdemon`; travel navs and moderation.
- **Lodge:** lists the DK and donation requirement.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for this race's village | Vicus Nefastus |
| minedeathchance | Percent chance to die in the mine | 50 |
| gemchance | Percent chance to find a gem on forest victory | 0 |
| gemmessage | Message when finding a gem | Your eyes catch a glint of light, you notice a gem! |
| goldloss | Percent less gold from creatures | 30 |
| mindk | Dragon kills needed | 20 |
| cost | Donation points needed | 0 |
| maxal | Maximum alignment to obtain the race | 33 |
| maxaltemphp | Maximum alignment for the new-day HP bonus | 33 |
| usefavor | Favor affects the temporary HP bonus | 1 |
| usefavorbonus | Maximum favor bonus, percentage points | 2.5 |
| maxtemphpbonus | Maximum temporary HP bonus percent | 14.5 |
| permhpallowed | Chance of permanent HP per new day | 1 |
| maxalpermhp | Maximum alignment for the permanent HP chance | 2 |
| permhpchance | Chance of permanent HP | 12 |
| permhpbonus | Permanent HP gained | 1 |
| candemote | Demote if alignment rises above `maxal` | 0 |
| charmchance | Chance to gain charm per new day | 33 |
| charmgain | Charm gained | 1 |
| hasminion | Race gets a minion | 1 |
| canheal | Chance of healing on every page | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| temphptoday | Temporary HP received today (hidden) | 0 |
| permhptoday | Received permanent HP today (reference only) | 0 |
| totalpermhp | Total permanent HP received (hidden) | 0 |

## Hooks
- `chooserace`, `setrace` — requirement checks, donation charge, home city.
- `newday` — demotion, charm, minion, HP bonuses.
- `everyhit` — random healing.
- `raceminedeath` — mine death chance and save message.
- `villagetext`, `travel`, `validlocation`, `moderate`, `changesetting` — village.
- `charstats` — shows the race.
- `pointsdesc` — Lodge requirement text.

## Database & files
None. Uninstall/rename update `accounts` and `cities` prefs. Readme: `modules/racearchdemon_city/readme.txt` (standard install steps).

## Notes
- Every hook calls `get_align()` without including `modules/alignment/func.php`; the bundled `alignment` module only includes that file inside some of its own hooks, so this can be a fatal "undefined function" error depending on hook order. Adding `require_once("modules/alignment/func.php");` at the top of `dohook` would fix it.
- Code for `battle-victory` and `creatureencounter` exists but those hooks are never registered, so `gemchance` and `goldloss` do nothing. `validforestloc` is not hooked.
- In `chooserace` a missing `break` falls through into `setrace`; harmless because the race is not yet set.
- `changesetting` and uninstall SQL do not escape village names.
