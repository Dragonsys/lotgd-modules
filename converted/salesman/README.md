# Shady Salesman

`salesman.php` · **Category:** Inn Specials · **Version:** 2.0.1 · **Author:** Red Yates

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
An inn event. A shady figure offers a mystery item for a price of gold per level. The player accepts or passes. Most
items help (a gem, a forest fight, healing, an ale, a charm or vitality potion, a better weapon or armor) and about one
in four hurts; a rare gold coin can be found too. Passing costs the same gold one time in four. He shows up at most
once a day and only to players who can pay.

## Installing on Resurrection
1. Unzip `salesman.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `salesman.php` in `modules/` and this README in `docs/salesman/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `salesman` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'salesman'` to `resurrection_bundled_modules()` and
   `'salesman' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| rawchance | Raw chance of meeting him (the event's weight against other inn events) | range 5-100 | 50 |
| costperlevel | Gold per level the item costs | int | 25 |
| carrydk | Do hitpoints gained or lost here carry across dragon kills | bool | 1 |

| Preference | Description | Type | Default |
|---|---|---|---|
| seentoday | He was met today | bool | 0 |
| hascoin | The player holds the rare gold coin | bool | 0 |
| extrahps | Maximum hitpoints gained (or lost) from the vitality potions | int | 0 |

## Changes from the original
- Version raised from 1.5 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/salesman/salesman.zip>). Nothing else changed from the tested 2.0.
- Version raised from 1.5 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`. The settings group title was corrected; `extrahps` had no default
  (now 0); every `get_module_setting()` / `get_module_pref()` / `set_module_pref()` names the module.
- **The event's chance is computed again.** 1.1.2 registered the inn event with the chance "salesman_seentest()"; Resurrection
  accepts only a plain number there. The event is now registered with `return 100;` and the module's `collect-events`
  hook sets its chance for the player on every draw (the `rawchance` setting, or 0 once he was met today), then
  shares the draw out again, as the game does.
- **No second page header.** The event called `page_header()` again on a page the inn had already started. It no longer does.
- **Hitpoints bought here now follow the dragon-kill rule.** The original counted `extrahps` but never acted on it, so
  the setting "carry across DKs" did nothing. A new `hprecalc` hook works as Cedrik's potions do: the hitpoints carry
  over the kill (the default) or are given up (the count goes back to 0).
- Gold and stats never go out of range: the price is whole and never negative (a negative `costperlevel` asks 0); the
  heal and loss are whole numbers; hitpoints never go below 1; a vitality loss never takes maximum hitpoints below
  the level's own 10 per level; charm, attack and defense never go below 0; weapon and armor values are whole numbers;
  a bad ale takes a forest fight only when one is left (otherwise it costs hitpoints).
- A weapon or armor whose name would pass 50 characters with " +1" or " -1" added is left as it is (the name column is
  50 characters), and the box still opens.
- The drinks effect adds 33 to drunkenness and stops at 100 (it went on without a limit), and runs only while the
  `drinks` module is on; without it the ale simply heals or hurts. The Way of the Hero weapon and armor checks are made
  only while that module is on.
- Cedrik's potion strengths (`vitalgain`, `charmgain`) are read only while `cedrikspotions` is on (otherwise 1).
- Paying and the other money changes are logged with `debuglog` as before.

## Limits on Resurrection
- The Accept and Pass choices are plain links in the inn event page (event choices on the game's own page may be links);
  they are only honoured while the offer is pending.
- Resurrection's inn only runs events when the game setting `innchance` is above 0; it is 0 by default. This is the
  game's own setting, not this module's.
- `wayofthehero` and `globalhp` are not part of Resurrection; without them those two checks are simply off.

## Original
The unconverted module and its documentation: [`classic-lotgd/salesman.php`](../../classic-lotgd/salesman.php),
[`docs/modules/salesman.md`](../../docs/modules/salesman.md).
