# Get even with the old man

`gewtom.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** Damien

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event tied to the Dark Horse Tavern's dice game. The module keeps track of the gold a player loses to the
old man at dice. In the forest, a player who has played may catch the old man with marked cards: examining his stuff
either finds more cheating gear (beating him returns 1-50% of the recorded losses) or nothing (he is insulted, and the
player may try to bribe him). While beaten or accused, the old man refuses to play in the tavern for the rest of the
day. Players who never gambled just see him resting and gain a charm point or a forest fight.

## Installing on Resurrection
1. Unzip `gewtom.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `gewtom.php` in
   `modules/` and this README in `docs/gewtom/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gewtom` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gewtom'` to `resurrection_bundled_modules()` and
   `'gewtom' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

Needs the `darkhorse` and `game_dice` modules, which Resurrection bundles; install and activate them first. The
module lists both as requirements, so the game refuses to install it (and does not load it) while either is
missing or inactive.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| bribecost | Price of the bribe | int | 200 |

| Preference | Description | Type | Default |
|---|---|---|---|
| hasbeaten | Has beaten the old man (today) | bool | 0 |
| hasaccused | Has accused the old man (today) | bool | 0 |
| hasplayed | Has played the dice game | bool | 0 |
| losses | Gold lost to the old man (not yet won back) | int | 0 |
| lastlose | Gold lost last time | int | 0 |
| lastgame | Last dice wager counted (its id); added in the conversion | viewonly | |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gewtom/gewtom.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 lists `game_dice` and `darkhorse` (1.0 or later) under `requires` in the module info, so the game refuses the install before it writes the module row; before, the row was written and only then did the install function refuse, leaving a half-installed entry. The install function keeps its own check. The module hooks nothing the dragon point page runs, so the requirement does not trip the problem the other modules avoid by having none. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Loss tracking.** The original compared the player's gold before (`header-runmodule`) and after
  (`footer-runmodule`) a GET of `game_dice` with `bet>0&what=keep`. Resurrection's dice game is rewritten: it is a
  POST form, takes the stake when the bet is placed and settles it when the player keeps a roll, and refuses the old
  GET links, so that comparison never saw a loss. The module now reads the settled wager the game stores for the
  player (`\Resurrection\Game\DarkHorseState::read()` of `specialmisc`) in `footer-runmodule` on the `game_dice`
  page: a completed dice wager sets `hasplayed`, and a lost one adds its stake to `losses` (and sets `lastlose`).
  Each wager is counted once, by the id the game gives it (kept in the new `lastgame` pref), so a reload, a refused
  form or the game page shown again does not count it twice. The `header-runmodule` hook is no longer registered.
- **The event's pages.** The original's event called `page_header()`/`page_footer()` itself inside the forest page
  and linked to its own `runmodule.php` pages, which changed gold and prefs on GET requests (Resurrection requires a
  POST for those). Examine, beat and bribe are now steps of the forest event (`forest.php?op=examine`, `op=beat`,
  `op=bribe`, with `specialinc` kept between them), which may use GET links as the bundled events do. "Let him be",
  "Nah, Forget it" and "Return to the forest" while a choice is open end the event (`op=leave`). The texts and the
  odds are unchanged. `gewtom_run()` now only shows a link back to the forest.
- **Blocking the tavern games.** The `header-forest` hook still turns the tavern's `op=oldman` into a refusal while
  the player has beaten or accused the old man, but now only while the Dark Horse event is the one in progress, and
  never while the player has an unfinished wager (so they can still finish or abandon it there).
- The recovered gold was added unrounded (fractional gold, a PHP 8 deprecation on the integer column); it is now the
  rounded amount the text shows.
- The install check used `and`, so it refused only when both `game_dice` and `darkhorse` were missing; it now refuses
  when either is missing.
- Prefs and the setting are cast to integers and named with the module; the bribe price is at least 0.
- The nav texts with the bribe price use `addnav(array("... %s gold", $cost), ...)` instead of string concatenation.

## Limits on Resurrection
- Only the dice game's losses count, as in the original; the tavern's other games (stones, five-six) do not, but the
  old man refuses all of them while he is angry, as before.
- Losses from dice games played before this module was installed are not known.
- As in the original, a player who never gambles gets a free charm point or forest fight every time the event fires
  (chance 100), `hasplayed` never resets, and after a beating `losses` is 0, so later beatings return nothing until
  more is lost.
- The `header-forest` refusal and the tavern's games are worth a live test: Resurrection's tavern reads `op` after the
  hook, as 1.1.2 did, but its pages are new.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/gewtom.php`](../../classic-lotgd/gewtom.php),
[`docs/modules/gewtom.md`](../../docs/modules/gewtom.md).
