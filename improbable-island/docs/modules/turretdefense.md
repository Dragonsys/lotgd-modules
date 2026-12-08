# Turret Defense

`improbable-island/modules/turretdefense.php` · **Category:** Village · **Version:** 2011-12-27 1.3.2 · **Author:** Cousjava
**Requires:** None declared (needs onslaught, wcgpoints, cityprefs, staminasystem)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A community add-on for Improbable Island's monster sieges: players donate Cobblestones (World Community Grid points from wcgpoints) to their outpost's ammunition supply, then man the turrets to shoot at the besieging horde. It needs the onslaught, wcgpoints, cityprefs and Stamina modules, and parts of it are unfinished.

## What it does
- Adds **Man the turrets!** to the village gate nav. The intro text varies by outpost.
- **Give Cobblestones:** the player types a number; if it is positive and no more than their unspent wcgpoints Cobblestones, it is added to their `spent` total in wcgpoints and to the outpost's `citycobbles` supply.
- **Fire turrets:** with a high threat (100+) and walls weaker than the horde, there is a 20% chance a monster attacks first (sends the player to onslaught's fight). Otherwise the player types how many of the outpost's cobbles to load. The number must be within the outpost's supply, at least `mincobbles` and at most `maxcobbles` (or any if `maxcobbles` is -1).
  - Damage is `cobbles x cobbledamage`. A random monster HP between `minmonsterhp` and `maxmonsterhp` is rolled; if the damage beats it and two further rolls against the threat level and the player's Stamina succeed, a monster is killed and the outpost's `creatures` count drops by 1. Kill messages vary by outpost and, in Improbable Central, by race.
  - Otherwise a monster may reach the player (chance based on `monsterreachchance` x threat level against Stamina) and a fight starts with a 1-round surprise penalty; or the shot simply misses.
- The used cobbles are removed from the outpost's supply.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxcobbles | Maximum cobblestones that can be loaded (-1 for no limit) | 0 |
| mincobbles | Minimum cobblestones that can be loaded | 0 |
| cobbledamage | Damage per cobblestone | 1 |
| minthreatlevel | Minimum threat level before players can fire | 40 |
| minmonsterhp | Minimum HP of a monster in a quick fight | 50 |
| maxmonsterhp | Maximum HP of a monster in a quick fight | 150 |
| monstereachchance | Percent chance a monster reaches the player after escaping the turret | 10 |

## Player preferences
None.

City preferences (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| citycobbles | Cobblestones in the city's supply | 0 |

## Hooks
- `village` – adds the turret link.
- `onslaught` – registered but not handled.

## Database & files
- Uses city object prefs `citycobbles` (own) and `creatures` (onslaught), wcgpoints prefs `points`/`spent`, and `creatures` table rows with `forest = 1` for monsters.

## Notes
- With the default `maxcobbles` of 0, every firing attempt is rejected as too many; an admin must set it (e.g. -1) first.
- `minthreatlevel` is never read: the code calls `get_module_setting($name)` with an undefined `$name`, so the Fire link is always offered.
- The setting key is spelled `monstereachchance` but the code reads `monsterreachchance`, so the reach chance is always 0 (monsters never reach the player).
- The race checks use bare words (`Human`, `Midget`, …) instead of strings. PHP 7 treats them as strings with a warning; PHP 8 throws a fatal error.
- The in-turret fight loops `while ($battle==true) include_once("battle.php");`, and later rounds post back to a page that expects the form fields; the multi-round fight appears unfinished.
- "Pleasantville" is misspelled "Plesantville", so that outpost gets the default texts. The Kittania kill message prints the monster array instead of its name.
