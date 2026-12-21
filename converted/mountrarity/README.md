# Mount Rarity

`mountrarity.php` · **Category:** Mounts · **Version:** 2.0.1 · **Author:** Red Yates

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives each mount a daily percentage chance of being in stock at the stables. Once a day the module rolls 1 to 100 for every
active mount; a roll above the mount's rarity makes it out of stock for that game day, and its "look at" link is removed from the
stables. The stables text either lists the mounts that are out of stock or tells players to come back tomorrow. The mount editor
shows each mount's rarity in its feature list.

## Installing on Resurrection
1. Unzip `mountrarity.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `mountrarity.php` in `modules/` and this README in `docs/mountrarity/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mountrarity` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mountrarity'` to `resurrection_bundled_modules()` and
   `'mountrarity' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| showout | List the mounts that are out of stock on a sign in the stables (off: a hint to come back tomorrow) | 0 |

Mount settings, on a "Mount Rarity" tab of each mount in the mount editor:

| Setting | Description | Default |
|---|---|---|
| rarity | Percentage chance of the mount being available each day (1 to 100) | 100 |
| unavailable | Is the mount unavailable today (set by the daily roll) | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mountrarity/mountrarity.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; the mount settings are read and written with the module's name given.
- The database loops use `foreach` over the query result.
- Buying is refused for a mount that is out of stock. The original only removed the "look at" link, so a buy page or form kept from
  earlier could still buy it. The module now also answers the game's `boughtmount` hook, which the game asks inside the purchase: the
  game then answers that the stable situation changed and changes nothing. This is an addition of mine.

## Limits on Resurrection
- The "look at" page of an out-of-stock mount can still be opened by typing its address (the game's stables decide what they offer);
  it cannot be bought.
- A player who already owns a mount that is out of stock today keeps it.
- The roll runs with the daily maintenance (`newday-runonce`, from `cron.php` or the web cron).

## Original
The unconverted module and its documentation: [`classic-lotgd/mountrarity.php`](../../classic-lotgd/mountrarity.php),
[`docs/modules/mountrarity.md`](../../docs/modules/mountrarity.md).
