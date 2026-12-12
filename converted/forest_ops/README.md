# Forest Special Ops(=call events)

`forest_ops.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Special Missions" link in the forest, a limited number of times per game day. Each game day the player is
offered one of five missions (Exploration, Lost Pets, Search & Rescue, Strategy, Hunt!); taking it starts a random
forest event from that mission's list straight away, without searching the forest for it.

## Installing on Resurrection
1. Copy `forest_ops.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `forest_ops` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'forest_ops'` to `resurrection_bundled_modules()` and
   `'forest_ops' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| dailyuses | Missions a player may start per game day | 1 |
| exploration | Exploration: forest event modules, separated by commas | abandoncastle,goldmine,keykeeper |
| lostandfound | Lost Pets | mrblack,ladyerwin |
| sr | Search & Rescue | distress |
| mindbomb | Strategy | riddles |
| runforrestrun | Hunt! | rabidwerewolf,fuujinraijin |

| Preference | Description | Default |
|---|---|---|
| used | Missions started today | 0 |
| event_today | Mission offered today (1-5; 0 = choose one) | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forest_ops/forest_ops.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **The event lists are settings.** The original hard-coded each mission's events, including modules that are not
  converted and `tsunade` (Not planned). Each mission now has a setting, a comma list of module names, with the
  original lists as defaults (without `tsunade`). At run time a mission only offers modules that are **active and have
  a forest event registered** (`module_event_hooks`, type `forest`); names that are missing, inactive, eventless or
  malformed are skipped. So `specialinc` never points at a missing module.
- **Today's mission is one that can start.** At each new day the mission is chosen among those with at least one
  available event (the original chose any of the five). If today's mission has none left (its modules were turned
  off), or the player has had no new day yet (a new player), the forest chooses one when it shows the link. If no
  mission has an available event, the link is not shown.
- **A use counts only when an event starts.** The original counted a use on every module page, whatever happened.
  The mission link now opens a page (a GET that changes nothing) with a "Set out on the mission" button: a form with a
  one-use action token. The POST, in `resurrection_player_mutation()`, checks that the player is alive with
  hitpoints, has no event or fight pending, has a use left and that this is today's mission, picks one of its
  available events, sets `specialinc`, counts the use and goes to the forest, which runs the event. Otherwise nothing
  is changed and `resurrection_refuse_page()` offers the way back to the forest. This adds one click.
- The `event_today` preference is now declared (it was set without a declaration) so the Accounts editor shows it.
- The page's `op` is checked against the five missions (`Input::choice()`); anything else is refused (400).
- Prefs and settings are read as integers and with the module's name.

## Limits on Resurrection
- A mission starts the event directly, whatever chance the event normally has (its level or day conditions are not
  checked), as in the original. An event that checks its own conditions on its first page still does so.
- Of the default lists, only modules converted and installed on the server are offered: today that is `goldmine`
  (bundled), `distress` and `rabidwerewolf` if installed. `abandoncastle`, `keykeeper`, `mrblack`, `ladyerwin`,
  `riddles` and `fuujinraijin` are offered once they are converted and installed. Admins can put any forest event
  module in the lists.
- The bundled secured events (such as `goldmine`) show their own confirmation page first, as they do from a search.

## Original
The unconverted module and its documentation: [`modules/forest_ops.php`](../../modules/forest_ops.php),
[`docs/modules/forest_ops.md`](../../docs/modules/forest_ops.md).
