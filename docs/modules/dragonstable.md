# Aging Mounts

`classic-lotgd/dragonstable.php` · **Category:** Mounts · **Version:** 5.0 · **Author:** DaveS, based on Garland's Stables by Lonny LUmbert, idea by Tim Distel
**Requires:** None
**Source:** dragonstable.zip from dragonprime-reborn.ca

## Summary
Installs a set of dragon mounts in ten age stages (egg, hatchling, baby, young, juvenile, adolescent, adult, mature, immortal, celestial) and ages the player's dragon after each dragon kill, eventually retiring it.

## What it does
- **Install** inserts 80 mounts into the `mounts` table (10 ages × 8 colours: red, blue, black, white, purple, pink, orange, yellow) in category "Dragons", each costing 5 gems and 1000 gold, with a 10-round 1.0 atk/def buff. All are inserted **inactive**: the admin has to enable the egg mounts (and adjust stats/prices) in the mount editor. The new mount IDs are stored in the `<age>id<colour>` settings.
- **Stables**: adds the `description` text to Merick's stables.
- **After a dragon kill**: if the player owns one of the mounts their `eggage` counter goes up by 1. When `eggage` reaches the sum of the `dks` settings for the stages so far, the mount is swapped for the next age (default 5 DKs per stage). Once at Celestial age and past the total, there is a `death<colour>`% (default 25) chance per DK that the mount retires (the player loses it; optionally a system mail is sent).

## Settings
| Setting | Description | Default |
|---|---|---|
| description | Text inserted into Merick's Stables | You notice a collection of Dragon Eggs. |
| yom | Send a YoM when the mount retires | No |
| `<age>id<colour>` (age 1–10, colour 1–9) | Mount ID for that age/colour (view only, set by install) | – |
| `<age>dks<colour>` | Number of DKs the dragon stays at that age | 5 |
| death1 … death9 | Percent chance per DK that a Celestial dragon of that colour retires | 25 |

Colours 1–9 are Red, Blue, Green, Black, White, Purple, Pink, Orange, Yellow.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| dragonstable | Admin/Moderator access (unused) | 0 |
| eggage | Egg age (DKs counted) | 0 |

## Hooks
- `stables-desc` – prints the description (`modules/dragonstable/dohook/stables-desc.php`).
- `dragonkilltext` – ageing and retirement logic (`modules/dragonstable/dohook/dragonkilltext.php`).

## Database & files
- Inserts into and deletes from the core `mounts` table.
- `modules/dragonstable/dragonstable_install.php` (mount inserts), `dragonstable_uninstall.php` (deletes them), `dohook/`. A duplicate copy of the folder from the archive is in `modules/dragonstable/dragonstable/` and is not used.

## Notes
- No green mounts are installed even though Green has settings, and the IDs are stored one colour slot off from the setting labels (Black is saved as colour 3, etc.). It works internally but the settings page labels are misleading.
- The install's existence checks use `mysql_query()` (removed in PHP 7), and several of those queries have an unterminated quote, so re-installing can insert duplicates. The Egg buffs are stored with a malformed serialized string (`s:14"` missing a colon), so egg buffs will not unserialize.
- In `dragonkilltext.php` the egg check uses `=` instead of `==` (`$mid=get_module_setting('1id1')||...`), so every player with `eggage` 0 gets `eggage` set to 1 after a DK, whatever their mount.
- Leftover debug output "This is Chance: N" is shown to players at the retirement roll.
- Uninstall deletes only ages 1–9; the 8 Celestial mounts stay, and players riding deleted mounts are not cleaned up.
