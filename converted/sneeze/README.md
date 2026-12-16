# Sneeze

`sneeze.php` · **Category:** Inn Specials · **Version:** 2.0 · **Author:** Shannon Brown

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
An inn event. A patron sneezes all over the player. At the next new day the player comes down with a cold, a buff that
lowers defence to 85% for 200 rounds. Players are protected from the event while they are inside the spacing period since
the last sneeze, while they have many forest fights left, and (optionally) while they have few dragon kills.

## Installing on Resurrection
1. Copy `sneeze.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'sneeze'` to `resurrection_bundled_modules()` and
   `'sneeze' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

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
The unconverted module and its documentation: [`modules/sneeze.php`](../../modules/sneeze.php),
[`docs/modules/sneeze.md`](../../docs/modules/sneeze.md).
