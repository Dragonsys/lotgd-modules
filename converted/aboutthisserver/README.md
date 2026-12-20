# About this Server

`aboutthisserver.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Stephen Kise

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Replaces the game's About page with a page of your own: "About <server name>" as a heading and your description of the
server below it. Anyone, signed in or not, who opens the About page is sent to this page, and the About links on the
login page and in the Daily News point to it instead. The page keeps links to the core Game Setup Info, Module Info and
License Info pages, and those pages link back to it.

## Installing on Resurrection
1. Unzip `aboutthisserver.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `aboutthisserver.php` in `modules/` and this README in `docs/aboutthisserver/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `aboutthisserver` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'aboutthisserver'` to `resurrection_bundled_modules()` and
   `'aboutthisserver' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the server, shown as "About <name>" | Legend of the Green Dragon |
| short_name | Short name of the server, used in the "About <short name>" links | LoGD |
| message | Your description of the server (textarea, colour codes allowed) | This is a LoGD server! |

## Changes from the original
- Version raised from 1.0.1 to 2.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/aboutthisserver/aboutthisserver.zip>). Nothing else changed from the tested 2.0.0.
- Renamed from `aboutThisServer` to `aboutthisserver` (file, module name and functions), because Resurrection opens a
  module's settings page only for an all-lower-case module name. Upgrading from the original: uninstall
  `aboutThisServer` and remove its file before installing this one; the game matches module names without regard to
  case, so installing beside it would reuse the old module's row.
- Added the entry guard.
- Removed `override_forced_nav`; the page needs only `allowanonymous`, and every link to it is a normal nav.
- The core About page now redirects with the game's `redirect()`, which stops the page, instead of a bare
  `header('Location: ...')` that let `about.php` carry on.
- Removed the loop over the "About LoBD" nav section. That section only exists on Legend of the Blue Dragon, so on LoGD
  it read a missing array key (fatal here) and did nothing. On the Game Setup Info, Module Info and License Info pages,
  the "About LoGD" link now points to this module's page instead.
- The logged-out "Login Page" link goes to `index.php`, as the core About page's does, instead of `home.php`.
- The server name in the heading is escaped, and the description is printed as text with colour codes, not passed
  through as a translation string.
- Setting defaults changed from Legend of the Blue Dragon's ("Legend of the Blue Dragon", "LotBD", "This is an LotBD
  server!") to LoGD ones, without the leading space the original saved with each, and the second settings note now
  says where the description is shown.

## Limits on Resurrection
None known. The page changes nothing, so it needs no POST form.

## Original
The unconverted module and its documentation: [`classic-lotgd/aboutThisServer.php`](../../classic-lotgd/aboutThisServer.php),
[`docs/modules/aboutthisserver.md`](../../docs/modules/aboutthisserver.md).
