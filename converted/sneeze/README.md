# Sneeze

`sneeze.php` · **Category:** Inn Specials · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
An inn event. A patron sneezes all over the player. At the next new day the player comes down with a cold, a buff that
lowers defence to 85% for 200 rounds. Players are protected from the event while they are inside the spacing period since
the last sneeze, while they have many forest fights left, and (optionally) while they have few dragon kills.

## Installing on Resurrection
1. Unzip `sneeze.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `sneeze.php` in
   `modules/` and this README in `docs/sneeze/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `sneeze` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'sneeze'` to `resurrection_bundled_modules()` and
   `'sneeze' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| dkprot | Players with fewer dragon kills than this are protected | int | 0 |
| ffprot | Players with more than this many forest fights left are protected | int | 10 |
| dayprot | Days between sneezes (0 = no spacing) | range 0-10 | 5 |

| Preference | Description | Type | Default |
|---|---|---|---|
| lastsneeze | Days since the player was sneezed on (-1 while the cold is coming) | int | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/sneeze/sneeze.zip>). Nothing else changed from the tested 2.0.
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`. Every setting and preference call names the module, and the values
  tested are whole numbers.
- **The event's chance is computed again.** 1.1.2 registered the inn event with the chance "sneeze_chktest()"; Resurrection
  accepts only a plain number there. The event is now registered with `return 100;` and the module's `collect-events`
  hook sets its chance for the player on every draw (100, or 0 while a protection applies), then shares the draw out
  again, as the game does.
- The event no longer sets and clears `specialinc` around its two lines of text (it ended at once either way).

## Limits on Resurrection
- A player who was never sneezed on starts at 0 days and is protected until more days than the spacing have passed
  (the original's behaviour, kept).
- Resurrection's inn only runs events when the game setting `innchance` is above 0; it is 0 by default. This is the
  game's own setting, not this module's.

## Original
The unconverted module and its documentation: [`classic-lotgd/sneeze.php`](../../classic-lotgd/sneeze.php),
[`docs/modules/sneeze.md`](../../docs/modules/sneeze.md).
