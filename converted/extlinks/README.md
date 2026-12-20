# External Links

`extlinks.php` · **Category:** General · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds up to five admin-defined external links (a forum, a wiki, a chat server and so on) to the navigation on the login
page, in the villages and/or in the Shades. For each of the five slots the admin sets a navigation heading, the link
text, the address and where it appears: nowhere, or any combination of the login page, the village and the Shades. A
link appears only when both its text and its address are set. Slot 1 starts as "Forums" /
"LoGD Main Forums" (lotgd.net/forum) in all three places: change or clear it for your own server.

## Installing on Resurrection
1. Unzip `extlinks.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `extlinks.php` in `modules/` and this README in `docs/extlinks/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `extlinks` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'extlinks'` to `resurrection_bundled_modules()` and
   `'extlinks' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. Fill in the slots in its settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| link1heading ... link5heading | Navigation heading for the slot (shown even when the slot has no link) | Forums for slot 1, empty for 2 to 5 |
| link1title ... link5title | Link text | LoGD Main Forums for slot 1, empty for 2 to 5 |
| link1link ... link5link | Link address | http://lotgd.net/forum for slot 1, empty for 2 to 5 |
| link1show ... link5show | Where the slot appears: Nowhere, Index page, Village, Shades, or any combination | all three for slot 1, Nowhere for 2 to 5 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/extlinks/extlinks.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- **The display locations are a choice list, not a bitfield.** Resurrection shows a `bitfield` setting but never saves
  it, so the locations could not be changed. Each `linkNshow` setting is now an `enum` with the eight combinations of
  Index page (1), Village (2) and Shades (4); the stored value is the same sum as before, so settings saved by the
  original keep their meaning.
- Removed the `validatesettings` hook and its five `each()` loops (`each()` was removed in PHP 8, and that hook no longer
  fires on Resurrection): the choice list needs no conversion back into a number.
- The location value is cast to a whole number, and the heading, text and address are read as strings; headings and
  link texts are printed as plain text (`array("%s", ...)`), so a `%` in them is safe. A slot with an empty heading no
  longer adds an empty heading.
- The five slots' settings are written as plain `text` settings with a title line each (as the original did, but typed).

## Limits on Resurrection
- **Overlap with `homenavs`.** Both modules put admin-defined external links in the login page's navigation.
  `extlinks` has five slots and can also place links in the village and the Shades; `homenavs` has ten slots, on the
  login page only. They are not duplicates and can be used together (their headings and links just add up).
- Use ordinary `http(s)://` addresses; a `javascript:` link would be blocked by the game's Content Security Policy.
- A heading is added even when its slot has no text or address (as in the original).
- The original opened each link in a pop-up window. The game no longer opens pop-up windows (the module still asks for one, which
  older versions honour): on this game the link opens in the same window, and the game adds its page counter (`?c=...`) to the
  address, as it does to every navigation link.

## Original
The unconverted module and its documentation: [`classic-lotgd/extlinks.php`](../../classic-lotgd/extlinks.php),
[`docs/modules/extlinks.md`](../../docs/modules/extlinks.md).
