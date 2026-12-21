# Home Navs

`homenavs.php` · **Category:** PQcomp · **Version:** 2.0.1 · **Author:** Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets the admin add up to ten custom links, each under its own heading, to the navigation of the home (login) page,
for example to a forum or a wiki. A slot shows only when its heading, name and link are all filled in. The links open
in a new window.

## Installing on Resurrection
1. Unzip `homenavs.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `homenavs.php` in `modules/` and this README in `docs/homenavs/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `homenavs` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'homenavs'` to `resurrection_bundled_modules()` and
   `'homenavs' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it, and fill in
   the slots in its settings.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| nav1heading ... nav10heading | Nav heading for slot N | text | empty |
| nav1name ... nav10name | Link text for slot N | text | empty |
| nav1link ... nav10link | Link address for slot N | text | empty |

## Changes from the original
- Version raised from 1.12 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/homenavs/homenavs.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- **Bug fix that changes what the module does:** the loop ran over slots 0 to 9, so slot 10 never showed (and slot 0
  does not exist). It now runs over slots 1 to 10.

## Limits on Resurrection
- The uninstall message still says "Installing", as in the original.
- Use ordinary `http(s)://` addresses; a `javascript:` link would be blocked by the game's Content Security Policy.

## Original
The unconverted module and its documentation: [`classic-lotgd/homenavs.php`](../../classic-lotgd/homenavs.php),
[`docs/modules/homenavs.md`](../../docs/modules/homenavs.md).
