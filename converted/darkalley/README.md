# The Dark Alley

`darkalley.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Spider

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Dark Alley" location off the village, linked in the Tavern Street section of the village named in the
`alleyloc` setting. The alley page has a short description, a chat area ("You hear a muttering in the shadows", section
`alley`, 25 lines) and a way back to the village. On a plain visit there is a `specialchance` percent chance (default
15) of a random event from the modules that registered an event hook of type `darkalley`. Other modules add links
under the "Shady Houses" and "Other" headings through the `darkalley` hook. It is a framework: Eva's House (`eva`) is
the first module that uses it.

## Installing on Resurrection
1. Copy `darkalley.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `darkalley` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'darkalley'` to `resurrection_bundled_modules()` and
   `'darkalley' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| specialchance | Chance for something special in the alley (%) | range 0-100, step 1 | 15 |
| alleyloc | What city is the alley in (village name) | string, 25 characters | the server's village name |

No player preferences.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/darkalley/darkalley.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- `alleyloc` was a `location` setting (a select of the Cities module's places), a type Resurrection refuses (the module
  could not be configured); it is now a `string` holding the village name, with the same default.
- The `changesetting` and `village` hooks read their arguments with defaults (`?? ''`, and "Tavern Street" for the
  heading), and every `get_module_setting()`/`set_module_setting()` names the module.
- The alley's events are given a base link: `handle_event("darkalley", ...)` and `module_events("darkalley", ...)` now
  get `runmodule.php?module=darkalley&`. 1.1.2 passed nothing, so an alley event that built its own links from the base
  it is handed got `runmodule.php?`, which has no module name.
- `specialchance` is read as a whole number.
- The Refresh link of the chat (`refresh=1`) no longer starts a random event, as the village page does not
  (the original only skipped paging and posting).

## Limits on Resurrection
- The `darkalley` event type is the module's own slot, drawn by this page (`module_events()` works for any type). Only
  modules that register an event hook of type `darkalley`, or the `darkalley` nav hook, use it; as of this conversion
  Eva's House is the only converted module that does.
- The alley chat section `alley` is added to the Moderation list through the `moderate` hook, as before.

## Original
The unconverted module and its documentation: [`modules/darkalley.php`](../../modules/darkalley.php),
[`docs/modules/darkalley.md`](../../docs/modules/darkalley.md).
