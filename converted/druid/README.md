# Druid

`druid.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Strider and Talisman of Legendgard / Dragonprime

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event where an old druid offers the player a bowl of broth. Drinking it gives one of ten small random effects
(forest fights, gems, charm, experience, hitpoints, or one maximum hitpoint gained or lost); refusing gives one of four
smaller ones. Maximum hitpoints gained from the broth are counted, and at a dragon kill they are taken off again
unless the `carrydk` setting keeps them.

## Installing on Resurrection
1. Unzip `druid.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `druid.php` in
   `modules/` and this README in `docs/druid/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `druid` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'druid'` to `resurrection_bundled_modules()` and
   `'druid' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| carrydk | Do max hitpoints gained carry across dragon kills? | bool | No |

| Preference | Description | Type | Default |
|---|---|---|---|
| extrahps | Extra max hitpoints the player has gained | int | 0 |

## Changes from the original
- Version raised from 1.62 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/druid/druid.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Removed the `<br>` tag from the author text (it is shown escaped).
- The count of the player's "hp" dragon points used `each()`, removed in PHP 8 (and never reset the array first). It is
  now a `foreach` over the dragon points.
- The `extrahps` pref had no default; it now defaults to 0, and it is cast to an integer wherever it is used in
  arithmetic (an empty value throws on PHP 8). The `hprecalc` hook names the module when it reads and writes it.
- Experience gains and hitpoint losses are cast to integers after `round()`.

## Limits on Resurrection
- The optional `globalhp` module (it only changes the word "permanently"/"temporarily" in a message) is not part of
  Resurrection; without it the message depends on `carrydk` alone, as in the original.
- As in the bundled Forest Fairy, the extra hitpoints are taken off at a dragon kill through the `hprecalc` hook.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/druid.php`](../../classic-lotgd/druid.php),
[`docs/modules/druid.md`](../../docs/modules/druid.md).
