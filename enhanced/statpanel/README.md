# Stat Panel

`statpanel.php` · **Category:** Stat Display · **Version:** 1.0.0 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Replaces ten small modules that each add a line or two to the character stats: `displaycp`, `age`, `bankedgold`, `goldbank`, `showcharm`, `charmdisplay`, `dragonkills`, `drunkdisp`, `drnknsbar` and `extrastats`. Stat Panel is a clean-room rewrite that merges them. I wrote it from a description of what the old modules show, and no code and no text is taken from them.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/statpanel/statpanel.zip>

## What it does
It only adds lines to the stats panel at the side of the game. Nothing else changes, no page gets a new link, and the module keeps no table of its own.

There are twelve lines. The admin decides which of them exist at all, and each player then decides which of those they want to see. Out of the box all twelve are on for the admin, and a new player sees only the dragon kills and the days since the last one.

- **Age** (Personal Info) counts in years: sixteen, plus one for each day since the last dragon kill.
- **Gold in the bank** (Personal Info) shows what is in the bank, in red when the player owes the bank. A player can have it on its own line or beside the gold on hand, as `120 (5000)`. Beside the gold only works for the living and only while the balance is not zero; for anyone else it falls back to its own line.
- **Charm** (Personal Info) shows the charm number. A second switch adds a word for how it looks, from "Unremarkable" under 10 up through "Pleasant", "Striking" and "Dazzling" to "Breathtaking" at 70.
- **Favor** (Personal Info) shows favor with the overlord of the dead, but only for the living and only once they have some. The dead already have it in the panel.
- **Donation points** (Personal Info) shows the points left to spend and how many the player has earned in all, as `30 of 100`. Players who never donated do not get the line.
- **Master** (Personal Info) says whether the master has been seen today.
- **Drunkenness** (Vital Info) comes from the drinks module and is left out when that module is off. A player picks a word (Sober, Merry, Tipsy, Sloshed, Staggering, Under the Table) or a bar of five cells that turns from green to yellow to red.
- **Dragon kills** and **days since the last dragon kill** (Extra Info).
- **Player fights left today** (Extra Info), for the living.
- **Weapon damage** and **armor strength** (Equipment Info). Each one can stand on its own line, or sit beside the item's name on the Weapon or Armor row, as `Rusty Sword (8)`.

Everything but the drunkenness is already in the player's session, so the module makes no database lookups of its own. The game reads a module's settings and a player's preferences once and keeps them for the page. A line whose data is not there is left out instead of showing a blank.

## Installing on Resurrection
Needs Resurrection Enhanced 1.8.0 or later.

1. Unzip `statpanel.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `statpanel.php` in `modules/` and this README in `docs/statpanel/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `statpanel` is on the game's compatible module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection itself, which installs only its bundled modules, add `'statpanel'` to `resurrection_bundled_modules()` and `'statpanel' => '1.0.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module and activate it.

If any of the ten modules it replaces is installed, turn it off first, or the panel shows the same line twice.

## Settings
Each one lets players choose that line, or takes it away from them. All are on at first.

| Setting | Description | Default |
|---|---|---|
| allowage | Age in years | on |
| allowbank | Gold in the bank (on its own line or beside gold on hand) | on |
| allowcharm | Charm | on |
| allowcompliment | A word about looks beside the charm number | on |
| allowdk | Dragon kills | on |
| allowdaysdk | Days since the last dragon kill | on |
| allowmaster | Whether the master has been seen today | on |
| allowfavor | Favor with the overlord of the dead (for the living) | on |
| allowdonation | Donation points | on |
| allowpvp | Player fights left today | on |
| allowweapon | Weapon damage | on |
| allowarmor | Armor strength | on |
| allowdrunk | Drunkenness (needs the drinks module) | on |

## Preferences
Each player's own choices, on the Preferences page. The line switches are named `user_show` plus the line, for example `user_showcharm`.

| Preference | Description | Default |
|---|---|---|
| user_showage, user_showbank, user_showcharm, user_showmaster, user_showfavor, user_showdonation, user_showpvp, user_showweapon, user_showarmor, user_showdrunk | Show that line | off |
| user_showdk, user_showdaysdk | Show the dragon kills and the days since the last one | on |
| user_showcompliment | Add a word about looks to the charm line | off |
| user_bankstyle | Show the bank balance on its own line or beside the gold on hand | on its own line |
| user_drunkstyle | Show drunkenness as a word or as a bar | a word |
| user_weaponstyle | Show the weapon damage on its own line or beside the weapon's name | on its own line |
| user_armorstyle | Show the armor strength on its own line or beside the armor's name | on its own line |

## Limits
- A preference has an effect only while the admin allows that line.
- The compliment needs the charm line to be on as well.
- Dead players see the lines that still make sense for them: age, bank, charm, donation points, dragon kills, days since the last dragon kill, weapon damage and armor strength. Favor, the master, drunkenness and the player fights are for the living.
- The drunkenness line reads the `drunkeness` preference of the core drinks module. Without that module it does not appear.
- The module does not change what the game stores. It only reads it.

## Credits
Stat Panel is a clean-room rewrite. Its starting ideas, optional extra lines for the stats panel, come from `displaycp` by Chris Vorndran, `age` by Lurch, `bankedgold` by Kurt P., `goldbank` by Frederic Hutow, `showcharm` by Joshua Ecklund, `charmdisplay` by Chris Vorndran, `dragonkills` by Michael Tartre, `drunkdisp` by Hex, `drnknsbar` by Death Dragon and `extrastats` by UnderDark. No code or text from them is used.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license ([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share or change it, keep its credits, do not use it for commercial gain, and share your version under the same license.
