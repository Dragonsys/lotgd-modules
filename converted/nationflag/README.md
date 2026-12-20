# National Flags

`nationflag.php` · **Category:** Stat Display · **Version:** 2.0.1 · **Author:** Chris Vorndran, Idea: Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Players pick their nationality on an options page linked from Preferences, from a drop-down built from the flag images in
`images/nationflag/` (193 countries). On a player's bio page the flag and country name are shown, either in the
nav column under "Nationality" or in the bio stats as "Nationality: [flag] (Country)".

## Installing on Resurrection
1. Unzip `nationflag.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `nationflag.php` in `modules/`, its pictures in `images/nationflag/` and this README in `docs/nationflag/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `nationflag` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'nationflag'` to `resurrection_bundled_modules()` and
   `'nationflag' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| where | Where to display the flag (In Nav / Amongst Bio) | In Nav |

| Preference | Description | Default |
|---|---|---|
| nationality | What is your nationality? (one choice per flag file) | None |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/nationflag/nationflag.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Removed the `<br>` from the author text (author text is shown escaped).
- The flags moved from `modules/nationflag/` to the game's `images/nationflag/`. Resurrection's sample server rules
  (`docs/hosting/nginx.conf`, `apache.conf`, `htaccess`) refuse every request under `modules/`, so flags kept there
  showed as broken images; `images/` is served. No server rule needs changing.
- The flag folder is read with an absolute path (`dirname(__DIR__)`) instead of a relative one, so the list also
  builds when the module info is read from the command line (upgrade script).
- Only image files (`.jpg`, `.jpeg`, `.gif`, `.png`) become nationalities. Anything else in the folder is skipped,
  such as `Thumbs.db` or the `@eaDir` folders Synology's indexer creates.
- `closedir()` is only called when the folder opened (PHP 8: `closedir(false)` is a TypeError); a missing folder now
  gives just the "None" choice instead of killing the page.
- The flag list is sorted by name (it was in the folder's arbitrary order); file names containing `,` or `|` are
  skipped because they would break the enum declaration.
- The `acctid` from the hook is read with `?? 0`, and the pref is cast to string.
- The stored file name and the country label are escaped (and URL-encoded in the `src`) before they go into markup
  (doc Notes: raw pref in HTML). Added `alt=''` to the images.
- **Player options page.** Resurrection's Preferences page refuses every module preference a player posts, so while
  this module was active nobody could save Preferences. The player preference lost its `user_` prefix
  (`user_nationality` → `nationality`) and moved to the module's own page, `runmodule.php?module=nationflag&op=options`: a POST form with a one-use
  action token, linked as "Nationality" under "Module Options" on Preferences. Installing or reinstalling the module
  moves each player's stored value to the new name.

## Limits on Resurrection
- The images are local, so the Content Security Policy (`img-src 'self'`) allows them.
- A player who picked a flag that is later removed from `images/nationflag/` keeps it as their pref; their bio then
  shows a broken image until they pick again.

## Original
The unconverted module and its documentation: [`classic-lotgd/nationflag.php`](../../classic-lotgd/nationflag.php),
[`classic-lotgd/nationflag/`](../../classic-lotgd/nationflag/), [`docs/modules/nationflag.md`](../../docs/modules/nationflag.md).
