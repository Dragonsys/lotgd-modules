# Stat Display Control Panel

`displaycp.php` · **Category:** Stat Display · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds optional lines to the character stats: Specialty (Vital Info), Dragonkills and Days Since DK (Extra Info), Charm,
Gold in Bank and Seen Master (Personal Info), Favor (while alive; under the heading the admin picks), the available
and total Donation Points and Player Fights (Extra Info), and a drunkenness bar with a level name (Extra Info). Each
player chooses what to see on the Preferences page, and the admin can switch any item off for everyone.

It overlaps other Stat Display modules, which add the same or similar rows (see Limits): a row set by two modules under
the same section and label is one row; rows under different labels or sections are separate.

## Installing on Resurrection
1. Unzip `displaycp.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `displaycp.php` in `modules/` and this README in `docs/displaycp/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `displaycp` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'displaycp'` to `resurrection_bundled_modules()` and
   `'displaycp' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Meaning | Default |
|---|---|---|
| `sober`, `level1` to `level5` | Names of the drunkenness levels (below 5, 5-19, 20-39, 40-59, 60-79, 80 and up) | Sober, Buzzed, Tipsy, Sloshed, Stumbling, Crap-Faced |
| `wo` | Which heading Favor falls under (Vital Info, Personal Info, Extra Info) | Vital Info |
| `spec`, `charm`, `dk`, `dsdk`, `gib`, `mast`, `fav`, `donate`, `drunk`, `pf` | Admin overrides: allow players to show that item | Yes |

| Preference | Meaning | Default |
|---|---|---|
| `user_showspec`, `user_showdk`, `user_showdsdk` | Specialty, Dragonkills, Days Since DK | Yes |
| `user_showcharm`, `user_showgib`, `user_showmast`, `user_sfav`, `user_showpart`, `user_showfull`, `user_showdrunk`, `user_showpf` | Charm, Gold in Bank, Seen Master, Favor (alive), current and total Donation Points, Drunkeness, PvPs | No |

## Changes from the original
- Version raised from 1.22 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/displaycp/displaycp.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- The drunkenness bar was an inline-styled `<table>` (`style=`, `bgcolor` are refused by the Content Security Policy); it is
  now the game's own bar classes (`rz-statbar-track` and `rz-statbar-fill rz-fill-N`), in one colour (the per-level
  colours are not reproduced). The level name is escaped, so HTML in a level-name setting shows as text.
- The `specialtynames` hook was called on every `charstats` call even when the Specialty line was off; it is now called
  only when needed. A player with no specialty (or one the hook does not know) gets no empty Specialty row, and the name
  is escaped.
- The preference label "Favor `iwhilst alive`i" carried format codes, which a label must not (setting and preference
  labels are plain text): now "Favor whilst alive".
- `$title` was undefined when the heading setting was empty; it now starts as Vital Info. The values read from the
  account and from the drinks module are cast to integers (a missing drinks preference is 0), and the percentage and
  clamping were reduced to what the bar needs.
- Every `get_module_pref()`/`get_module_setting()` call names this module, because the hook calls another module's hook first.

## Limits on Resurrection
- **charmdisplay** (on a Resurrection game) shows the Charm row under the same label, so the row is shared, not
  doubled; **goldbank** appends the bank balance in brackets to the Gold tile, and
  this module's own Gold in Bank row shows it separately (both can be on); **drnknsbar** shows a text "Drunkeness" row
  under Personal Info and this module's bar a "Drunkeness" row under Extra Info (both can be on).
- The drunkenness reads the `drinks` module's preference; without that module the bar always reads "Sober".
- The bar has the game's single bar colour.

## Original
The unconverted module and its documentation: [`classic-lotgd/displaycp.php`](../../classic-lotgd/displaycp.php),
[`docs/modules/displaycp.md`](../../docs/modules/displaycp.md).
