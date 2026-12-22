# Race - Archangel

`classic-lotgd/racearchangel_city.php` · **Category:** Races · **Version:** 2.0 · **Author:** RPGSL with modifications by RPGee.com
**Requires:** alignment 1.8, racehuman (core)
**Source:** Races__racearchangel_city0.zip from dragonprime-reborn.ca

## Summary
A high-level "good" race with its own village (Vicus Sanctum). Archangels get a cherub minion, random healing during fights, charm and hitpoint bonuses on new days, all tied to staying at high alignment. Optionally costs donation points. Several parts of it are broken (see Notes).

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. It adds a new race with its own village, and the new day refuses that race. The module sets `accounts.race` to a non-bundled race, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** offered when the player has `mindk` dragon kills (default 20), at least `cost` unspent donation points (default 0) and alignment of at least `minal` (default 66). Choosing it deducts `cost` donation points.
- **Home city:** with `cities`, home city and location become the Archangel village.
- **New day** (Archangels only):
  - If alignment has dropped below `minal` and `candemote` is on, the player is demoted to Angel (if `raceangel` is active) or Human.
  - `charmchance`% (default 33) to gain `charmgain` charm (default 1).
  - If `hasminion` is on, a permanent "Cherub of Light" minion hits the enemy for 0 to 2+floor(level/2) each round (not in PvP or training).
  - If alignment is at least `minaltemphp` (66): bonus hitpoints for the day of 0.1–10% of max HP plus a favor-based amount, capped at `maxtemphpbonus`% (14.5). If alignment is also at least `minalpermhp` (98) and `permhpallowed` is on, `permhpchance`% (12) to gain `permhpbonus` (1) permanent max HP. Otherwise the player is told to be more good.
- **Every page (`everyhit`):** if `canheal` is on, roughly (level+1) in 200 chance to heal 2 to level×2.5 HP when injured. This can push HP above maximum.
- **Mine:** `minedeathchance`% (default 50) death chance.
- **Village (with `cities`):** marble-and-gold village text, clock tower, cherub calendar, "chants" sayline, chat section `village-Archangel`; travel navs from other cities; listed in moderation.
- **Lodge:** `pointsdesc` lists the DK and donation-point requirement when either is above 0.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for this race's village | Vicus Sanctum |
| minedeathchance | Percent chance to die in the mine | 50 |
| gemchance | Percent chance to find a gem on forest victory (below level 15) | 0 |
| gemmessage | Found gem message | Your eyes catch a glint of light, you notice a gem! |
| goldloss | Percent of gold lost from creatures | 30 |
| mindk | Dragon kills needed for the race | 20 |
| cost | Donation points needed for the race | 0 |
| minal | Minimum alignment for the race | 66 |
| candemote | Demote if alignment drops below minimum | 0 |
| minaltemphp | Minimum alignment for the new-day temporary HP bonus | 66 |
| usefavorbonus | Percent of favor added to the temporary HP bonus | 2.5 |
| maxtemphpbonus | Maximum temporary HP bonus (percent of max HP) | 14.5 |
| permhpallowed | Can gain permanent HP | 1 |
| minalpermhp | Minimum alignment for permanent HP | 98 |
| permhpchance | Percent chance to gain permanent HP | 12 |
| permhpbonus | Permanent HP gained | 1 |
| charmchance | Percent chance to gain charm on new day | 33 |
| charmgain | Charm gained | 1 |
| hasminion | Allow the cherub minion | 1 |
| canheal | Random healing on every page | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| temphptoday | Temporary HP gained today (hidden) | 0 |
| totalpermhp | Total permanent HP received (hidden) | 0 |
| permhptoday | Received permanent HP today (hidden) | 0 |

## Hooks
- `chooserace`, `setrace` — DK / donation / alignment check; charges donation points; sets home city.
- `newday` — demotion, charm, minion, temporary and permanent HP.
- `everyhit` — random healing.
- `raceminedeath` — mine death chance and save message.
- `villagetext`, `travel`, `validlocation`, `moderate`, `changesetting` — village.
- `charstats` — shows the race.
- `pointsdesc` — Lodge requirement text.

## Database & files
No tables. Code is split into `modules/racearchangel_city/` (`getmoduleinfo.php`, `install.php`, `uninstall.php`, `dohook/<hookname>.php`, `func/checkcity.php`). Uses `modules/alignment/func.php` (`get_align()`). Uninstall/rename update `accounts` and `cities` prefs.

## Notes
- **Favor wipe bug:** the new-day code does `$session['user']['deathpower'] *= $usefavorbonus / 100` (with the setting already divided by 100), so every qualifying new day multiplies the player's favor by 0.00025, effectively resetting it to 0. Set `usefavorbonus` to 0 to avoid this.
- `battle-victory.php` and `creatureencounter.php` exist but those hooks are never registered, so `gemchance` and `goldloss` do nothing. `validforestloc` is not hooked either.
- `validlocation.php` uses `$city`, which is not defined in that scope, so the village is registered under an empty name; travel validation through `cities` may fail.
- Hook files are loaded with `require_once`, so each hook body (and `checkcity.php`) runs at most once per page request; `villagetext` only gets `$city` from `checkcity.php` the first time.
- Newest-player lookup uses the literal string `'newest-$city'` (single quotes), so it never finds the newest resident.
- `$usefavor` is undefined, so the favor-specific new-day message never shows.
- Demotion changes the race but not the home city.
- `changesetting` and uninstall SQL do not escape village names.
