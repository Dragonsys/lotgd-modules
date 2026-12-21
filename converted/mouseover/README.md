# Mouse Over Script

`mouseover.php` · **Category:** General · **Version:** 2.0.1 · **Author:** TeMpTeD, with modifications by CortalUX.

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows the player's weapon and armour in the character stats with a tooltip: hovering the name shows
"Weapon Details: Attack: X | Value: Y" or "Armor Details: Defense: X | Value: Y". Each tooltip can be turned off
per player on the Preferences page.

## Installing on Resurrection
1. Unzip `mouseover.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `mouseover.php` in `modules/` and this README in `docs/mouseover/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mouseover` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mouseover'` to `resurrection_bundled_modules()` and
   `'mouseover' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
No settings. Two player preferences:

| Preference | Meaning | Default |
|---|---|---|
| `user_weapon` | Show weapon with mouseover? | Yes |
| `user_armor` | Show armor with mouseover? | Yes |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mouseover/mouseover.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`; removed the colour codes from the author text.
- **No JavaScript library.** The domTT/domLib scripts (`modules/mouseover/`), the inline `<style>` and the two script
  tags added to every page's head are gone (the Content Security Policy refuses inline script, inline style and
  `onmouseover`). The tooltip is a plain `title` attribute on an `<abbr>` element around the name, so the browser
  shows it on hover (and a screen reader can read it). The `everyfooter` hook is no longer registered, and the
  support folder is not shipped.
- 1.1.2 passed the weapon and armour names through `appoencode(..., true)`, which does not escape HTML; the names are
  now rendered as text (colour codes kept, HTML escaped), and the tooltip text is escaped.
- A lone backtick at the end of a name is dropped before the name is rendered (the game's text encoder stops with a fatal error on it).
- The attack/defence and value are cast to integers; missing account keys read 0.

## Limits on Resurrection
- The tooltip is the browser's own `title` tooltip: no caption bar and no mouse-following box as domTT drew, and it
  does not show on a touch screen without a hover.
- Overlaps nothing, but shares the Weapon and Armor rows with the game's panel (the name is shown as before).

## Original
The unconverted module and its documentation: [`classic-lotgd/mouseover.php`](../../classic-lotgd/mouseover.php),
[`docs/modules/mouseover.md`](../../docs/modules/mouseover.md).
