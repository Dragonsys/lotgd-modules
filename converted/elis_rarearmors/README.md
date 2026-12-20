# Rare Armors

`elis_rarearmors.php` · **Category:** Eliwoods Module · **Version:** 2.0.1 · **Author:** Eliwood

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
On random "rare days" (by default 1 in 20), Pegasus's armor shop sells a much stronger set of armor: each item of
defense 1 to 15 is replaced by a named rare item with defense 16 to 30, at a fixed high price from 25,000 gold up to
300,000 gold. Once per game day the module rolls whether today is a rare day, and on a rare day every player's new-day
page announces it. The texts were translated from German; it is a companion to `elis_rareweapons`.

## Installing on Resurrection
1. Unzip `elis_rarearmors.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `elis_rarearmors.php` in `modules/` and this README in `docs/elis_rarearmors/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `elis_rarearmors` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'elis_rarearmors'` to `resurrection_bundled_modules()` and
   `'elis_rarearmors' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| hasrare | Rare armor on sale today (set automatically each game day) | 0 |
| chance1 | Which number must be rolled? | 18 |
| chance2 | The roll is a random number from 1 to this | 20 |
| armor1 … armor15 | Names of the 15 rare items (defense 16 … 30) | Poison-Coated Breastplate, Holy Headpiece, Consecrated Shield, Jewel-Studded Armor, Shield of Darkness, Razor-Sharp Iron Gauntlets, Helm of Gloom, Titanium Gauntlets, Battle Angel Uniform, Mumbane, Mystic Shield, Consecrated Trousers of the Gods, Iron Shirt, Anti-Magic Armor, Mystic Shield of the Old Magic |

No player preferences.

## Changes from the original
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/elis_rarearmors/elis_rarearmors.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Translated from German into English: the new-day announcement, the setting labels and titles, and the default
  names of the 15 rare armors. The setting keys are unchanged, so saved values still match (a server that already
  stored the German names keeps them until an admin changes them). The module's name "Seltene Rüstungen" is now "Rare Armors".
- Saved the file as UTF-8 (the original was ISO-8859-1, whose umlauts are invalid UTF-8).
- Removed the leftover debug output in the `newday-runonce` hook (it printed the raw `chance1` and `chance2` values;
  doc Notes).
- The `modify-armor` hook now merges the rare defense, name and price into the shop row instead of replacing the whole
  row with only id, name, defense and value, so other fields (`level`, and any `skip`, `unavailable` or
  `alternatetext` set by core or other modules) are kept (doc Notes).
- `hasrare` is stored as 1 or 0 instead of `true` or `false` (which stored "1" or an empty string), so the stored value
  fits the setting's `bool` type. The day's roll and the checks are unchanged.
- Read `armorid` and `defense` with `?? 0`, so a row without them cannot raise an undefined-key warning.

## Limits on Resurrection
- The checked hooks all fire on Resurrection: `modify-armor` (armor.php's listing, and again inside the purchase, which
  re-reads the offered row through the same hook, so the rare price and defense are what the player pays and gets),
  `newday` and `newday-runonce`.
- `newday-runonce` fires only from the daily maintenance (`cron.php`, or web maintenance), not from a player's new
  day. Without scheduled maintenance the day's roll never runs and `hasrare` keeps its last value.
- The rare day is server-wide and changes only at the maintenance run; if it changes between a player's shop listing
  and the purchase, the purchase uses the new row (as in 1.1.2).
- Rare names longer than 50 characters (with colour codes) do not fit the player's armor column; keep the names short.
- As in 1.1.2, an item bought on a rare day keeps its high value, so the normal trade-in returns a large part of the
  price later.
- With the `availability` module (EquipmentAvailability), use its version 2.1.0 or later. Older versions keep stock
  only for armor1 to armor15, so on a rare day every rare row (strength 16 to 30) showed "This armor is currently
  not available." and could not be bought (as in 1.1.2). From 2.1.0 the rare items have no stock limit or raised price.

## Original
The unconverted module and its documentation: [`classic-lotgd/elis_rarearmors.php`](../../classic-lotgd/elis_rarearmors.php),
[`docs/modules/elis_rarearmors.md`](../../docs/modules/elis_rarearmors.md).
