# Other Way Resurrection

`otherwayresurrect.php` · **Category:** Shades · **Version:** 2.0.1 · **Author:** Seekey - based on Alternative Resurrection by Maeher

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A cheaper way back to the living from Ramius, for a price in body: the Mausoleum offers "Other Way (N favor)". The
resurrected player has few hitpoints, loses their turns (or has a fixed few), loses some charm, carries a 15-round
combat buff that weakens attack and defence ("Resurrection Side Effects"), and, as the settings choose, cannot enter the
forest or fight other players for the rest of the day. The admin can also hide the game's normal resurrection.

## Installing on Resurrection
1. Copy `otherwayresurrect.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `otherwayresurrect` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'otherwayresurrect'` to `resurrection_bundled_modules()` and
   `'otherwayresurrect' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| hppercentage | Percentage of hitpoints restored upon resurrection | range 1-100, step 1 | 1 |
| turnsblock | The resurrected player loses all turns | bool | 1 |
| turnsremaining | Turns the player has if the above is off | int | 5 |
| charmlost | Charm lost upon resurrection | int | 3 |
| favorcost | Favour the other way costs | int | 10 |
| blockfor | The forest is blocked the rest of the day | bool | 1 |
| blockpvp | Fighting other players is blocked the rest of the day | bool | 1 |
| blockressurect | The game's normal resurrection is blocked | bool | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| altressurected | The player came back this way today | bool | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/otherwayresurrect/otherwayresurrect.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`. The settings had no heading row; "Other Way Resurrection - Settings"
  was added.
- The hook moved from `ramiusfavors` to `mausoleum` (see Limits). The link shows when the player's favour is at least the
  cost (the original showed it at 10 favour whatever the cost was, so with a higher cost the favour could go below 0).
- **The resurrection is a POST.** The link opens an offer with one button, "Be resurrected", a form with the game's
  one-use action token (scope `otherwayresurrect-resurrect`), run in `resurrection_player_mutation()`. It checks again that
  the player is dead and has the favour, and that the day has not rolled over (a new day gives the dead their normal
  resurrection, so an old form is refused). A bare GET, a form sent twice, a form from before the favour changed or a new
  day and a forged post change nothing.
- **The original's brace bug.** Its `if ($charmlost>0) {` was not closed before the `else`, so the buff, the news and the
  day's mark were inside the charm check: with `charmlost` 0 the player was resurrected and then told they had not enough
  favour, with no buff, no news and no mark; and with too little favour the page was blank. All three are applied
  whatever `charmlost` is, and a player without the favour is told so with a way back.
- **The player was not made alive.** The original set the hitpoints and sent the player to the Shades without setting
  `alive`; the module now sets `alive`, adds the resurrection to the player's count and sets the restore page to the
  village. "Return to the living" goes to the village (the original: the Shades).
- `turnsremaining` 1 now gives the player 1 turn (the original wrote the "one turn" text but never set it); the charm
  taken is never more than the player has, and the text says how much was lost; the hitpoints are at least 1 and no more
  than the maximum; `favorcost`, `charmlost` and `turnsremaining` are clamped at 0.
- `$deathoverlord` was used before it was set (the name came out blank); it is read first.
- "Normal resurrection blocked" now works on the game's question page: the link `graveyard.php?op=resurrection` is hidden
  with `blocknav()` while that page is built (the `everyheader-loggedin` hook).
- The village hook sets the turns to 0 and blocks the forest and PvP links with `blocknav()` as the original did, now for
  a player whose day's mark is set (a living player only).

## Limits on Resurrection
- The original's `ramiusfavors` hook never fires in Resurrection, so the link is on the Mausoleum page, which fires
  `mausoleum`.
- The game's own resurrection ritual (100 favour, through a new day) is not changed; "Other Way" does not go through
  `newday.php`, so it does not give a new day's turns, interest or other daily changes. This is as the original.

## Original
The unconverted module and its documentation: [`modules/otherwayresurrect.php`](../../modules/otherwayresurrect.php),
[`docs/modules/otherwayresurrect.md`](../../docs/modules/otherwayresurrect.md).
