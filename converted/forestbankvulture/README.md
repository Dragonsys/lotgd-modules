# Forest Banking Vulture

`forestbankvulture.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** Catscradler

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A port of the banking vulture from LoRD. In the forest there is a secret, keyboard-only hotkey, **B**, that is not shown
in the navigation. Pressing it lets the player throw their gold pouch into the air, where an ugly vulture grabs it and
puts all the gold on hand into the bank. Players have to know about it to use it.

## Installing on Resurrection
1. Copy `forestbankvulture.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `forestbankvulture` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'forestbankvulture'` to `resurrection_bundled_modules()` and
   `'forestbankvulture' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestbankvulture/forestbankvulture.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **The hidden hotkey uses Resurrection's key map.** 1.1.2 stored an inline script line
  (`window.location='...'`) in `$quickkeys`; Resurrection's Content Security Policy forbids inline script, and its nav
  system now keeps hotkeys as data (`[action, url]`, read by `assets/ui/keys.js`), skipping anything else. The key is
  now stored as `array("go", url)`, so **B** still works and still has no visible nav. The "is the key taken?" check
  reads `$accesskeys` with `empty()` (an unset key was an undefined-index warning, fatal on Resurrection).
- **The deposit is a POST.** The hotkey opens the vulture's page (a GET that changes nothing), which offers a
  "Throw your gold pouch" button: a form with a one-use action token bound to the gold shown. The deposit runs in
  `resurrection_player_mutation()`, which checks again that the player is alive and has gold; a stale or refused form
  gets `resurrection_refuse_page()` with a way back to the forest. This is one more step than the original, where the
  key itself deposited the gold.
- Gold and the bank balance are handled as integers.

## Limits on Resurrection
- Works with or without `bankeagle` (it uses the **I** hotkey and a visible nav; the vulture uses **B** and none).
  If another forest nav claims **B** first, or blocks the vulture's link, the vulture is silently unavailable, as in
  the original.
- The hotkey works only with JavaScript on (Resurrection's `keys.js`), as 1.1.2's did. Without it there is no way to
  reach the vulture, which fits its "secret" nature.
- The hotkey is listed in the page's key map (in the page source), as the original's script was.
- Banking from the forest keeps gold safe from death and PvP without a trip to the village, as in the original.

## Original
The unconverted module and its documentation: [`modules/forestbankvulture.php`](../../modules/forestbankvulture.php),
[`docs/modules/forestbankvulture.md`](../../docs/modules/forestbankvulture.md).
