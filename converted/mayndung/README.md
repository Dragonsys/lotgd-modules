# Maynerd's Dungeon

`mayndung.php` · **Category:** Forest Specials · **Version:** 1.0.1 · **Author:** Alan Thomson

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A comic forest event (weight 100) in which the player trips a wire and wakes up in Dungeon Master Maynerd's torture
chamber. Asked whether they will lie still, the player can **Accept your fate** (hitpoints cut to 10%, then a potion
sets them to a random 10%–100% of maximum), **Struggle** (hitpoints cut to 10%, all gold on hand stolen) or **Lie back
and enjoy it** (one forest fight lost, hitpoints cut to 10%). Hitpoints never drop below 1. The original's fourth
choice, **Fight**, is not part of this conversion (see below).

## Installing on Resurrection
1. Unzip `mayndung.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `mayndung.php` in `modules/` and this README in `docs/mayndung/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mayndung` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mayndung'` to `resurrection_bundled_modules()` and
   `'mayndung' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.3 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mayndung/mayndung.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard; dropped the closing `?>`.
- **The "Fight?" choice is dropped**, with all of its code (`op=3`, `fight`, `fight1`, `fight2`, `win`, `lose`, the
  `battle.php` block and `fightnav()`). The event now offers three choices instead of four. Why:
  - In the original it never worked (the doc's Notes): "Fight?" linked straight to `forest.php?op=fight` without
    creating an opponent (the Redrick/Maynerd set-up steps were never linked), with `specialinc` already cleared, so
    the next click went to the core forest fight with no enemy. On Resurrection that link would hit the forest's combat
    route with no stored fight and be refused.
  - The intended fight cannot be handed to the forest either (brief section 9c, "When 9c cannot carry it"): losing was
    meant to be survived (hitpoints set to 1, gold taken, "beaten" news, a `lose` page), but the forest's defeat always
    kills; and it was two fights in a row (Redrick the Gimp, then Dungeon Master Maynerd, chained by the event's own
    `op=fight2` step, then an `op=win` page with its own news), driven from the event between fights.
  - The dropped code also had PHP 8 errors of its own: the typo `$session['user']['atack']` (undefined key), an
    undefined `$wonfight` and `$battle`, and `set_module_pref('wonfight')` on a preference the module never declares.
- **Struggle:** removed the scan of every account (`SELECT ... FROM accounts`) that counted players with no gold into
  an undefined `$num` and never used the count. The undefined variable is a warning (fatal on Resurrection), and the
  query did nothing for play. The unused `$loot` copy of the stolen gold went with it. The gold is still taken.
- Hitpoints set from `round()` and from the potion's percentage of maximum hitpoints are now whole numbers (`(int)`),
  as the database stored them before.

## Limits on Resurrection
- No "Fight?" choice (above). Players see three choices; the event's weight (100) is unchanged.
- `mayndung_dohook()` and `mayndung_run()` are kept as in the original; the module registers no hooks and has no page
  of its own, so neither is ever called.

## Original
The unconverted module and its documentation: [`classic-lotgd/mayndung.php`](../../classic-lotgd/mayndung.php),
[`docs/modules/mayndung.md`](../../docs/modules/mayndung.md).
