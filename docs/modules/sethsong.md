# Seth the Bard's Songs

`modules/sethsong.php` · **Category:** Inn · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
The classic "Listen to Seth the Bard" option at the inn, moved into a module. Each visit plays a random song with a small good or bad effect; visits per day are limited.

## What it does
- Adds "Listen to <bard> the Bard" under "Things to do" on the main inn page (bard name from the `bard` game setting).
- Once the player has listened `visits` times today, Seth's "throat is too dry".
- Each listen rolls 0-18 (equal odds):

| Roll | Effect |
|---|---|
| 0 | +2 forest fights |
| 1, 2, 6, 13, 14 | +1 forest fight (roll 1 names a random master from the `masters` table) |
| 3 | +`mingold`-`maxgold` gold |
| 4 | HP set to max(maxHP, HP) x (1 + `hpgain`%) |
| 5, 11 | -1 forest fight (min 0) |
| 7 | burp: lose `bhploss`% of max HP (min 1 HP left) |
| 8 | lose `goldloss` gold if the player has at least that much |
| 9 | +`mingems`-`maxgems` gems |
| 10, 12 | heal to full |
| 15 | female: +1 charm; male: +1 forest fight |
| 16 | string snaps: lose `shploss`% of max HP (min 1) |
| 17 | nothing |
| 18 | -1 charm |

- The counter `been` resets at new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| bhploss | Percent of hitpoints that can be lost when Seth burps (2-100) | 10 |
| shploss | Percent of hitpoints that can be lost when a string breaks (2-100) | 20 |
| hpgain | Percent of max hitpoints that can be gained (2-100) | 20 |
| maxgems | Most gems that can be found | 1 |
| mingems | Fewest gems that can be found | 1 |
| mingold | Minimum amount of gold you can find | 10 |
| maxgold | Maximum amount of gold you can find | 50 |
| goldloss | Amount of gold that can be lost (players with less lose nothing) | 5 |
| visits | How many times per day can a player listen to Seth | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| been | How many times they have listened to Seth today | 0 |

## Hooks
- `inn`: adds the listen link (only on the default inn page, `strolldown` and `fleedragon`).
- `newday`: resets `been`.

## Database & files
- Install migrates the old core `accounts.seenbard` column into module prefs and then drops that column. Reads the `masters` table.

## Notes
- The install migration writes prefs under module name `'seth'` instead of `'sethsong'`, so migrated values are never read (harmless since the counter resets daily, but the column is still dropped).
- `unset($session['user']['seenbard'])` in install has no effect because `$session` is not declared global there.
- Roll 4 multiplies the larger of current and max HP, so it always puts the player above max HP.
- Roll 9 with 0 gems prints both "you turn to go back" and "you notice 0 gems".
- Roll 18 can take charm below 0.
