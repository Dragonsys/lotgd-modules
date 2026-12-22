# Dragon Reject

`classic-lotgd/dragonreject.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** RPGee.com
**Requires:** None
**Source:** dragonreject.zip from dragonprime-reborn.ca

## Summary
A forest event that gives the player a short-sighted "Dragon Reject" companion, which adds a limited-use special attack to the fight menu. The attack can miss, hurt the enemy or burn the player.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Its purpose is a fight-menu special attack, but core fights never show or accept module abilities. The module uses `fightnav-specialties` and `apply-specialties` with `?reject=` links. In the Resurrection v1.1.0 source the hook is not fired on `forest.php`, which only shows the bundled specialty forms (`lib/fightnav.php:52-57`). `forest.php:27-30` refuses `skill` and `l`, and `lib/forest_combat.php:96` refuses other GET keys. The dragon fight uses only bundled forms too (`lib/specialty_combat.php:48-75`), and `pvp.php:51`, `train.php:5` and `lib/graveyard_combat.php:87` refuse extra keys.

## What it does
- Forest event (chance 100). If the player does not already have a Dragon Reject with uses left, they gain one with `maxuses` (default 10) attacks. Otherwise the dragon just "senses a brethren".
- In combat a "Reject Attack!" nav appears while uses remain. Each use rolls 1–100:
  - 1–45: miss.
  - 46–90: one-round swipe for 5–8 × player level damage.
  - 91–95: fire breath for 10–16 × player level damage.
  - 96–100: the fire hits the player for 10–40% of max hitpoints (never kills; leaves at least 1).
- On each system new day, every player with uses left is refilled to `maxuses`, and the `has` flag is cleared for everyone.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxuses | Number of attacks per system new day | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| uses | Number of attacks remaining | 0 |
| has | Has a Dragon Reject? | 0 |

## Hooks
- `newday-runonce` – bulk SQL update: refills `uses` (only where it is non-zero) and clears `has`.
- `fightnav-specialties` – adds the Reject Attack nav.
- `apply-specialties` – resolves the attack when `reject=1` is in the URL.
- Event hook `forest` – chance 100.

## Database & files
Writes directly to `module_userprefs`. No other files.

## Notes
- Because the new day clears `has` for everyone, the "already have one" branch rarely applies and players can be given a fresh set of uses by the event repeatedly.
- Players who used up all their attacks are never refilled by the new day (the update only touches non-zero values) until they meet the event again.
- `runevent` uses `case forest:` (an unquoted constant); this is an "undefined constant" Error on PHP 8, so the event will crash there.
