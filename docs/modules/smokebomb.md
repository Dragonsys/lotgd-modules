# Smoke Bomb

`classic-lotgd/smokebomb.php` · **Category:** Lodge · **Version:** 1.02 · **Author:** Enhas, based on racestorm by Chris Vorndran
**Requires:** thieves 1.7 (core distribution)
**Source:** smokebomb.zip from dragonprime-reborn.ca

## Summary
A Hunter's Lodge item: players spend donation points on smoke bombs, which let them escape Lonestrider's thieves forest event instead of paying or fighting.

## Resurrection compatibility
**Not planned for conversion.** The converted `smokescreen` already does the same.

## What it does
- **Lodge:** "Buy a Smoke Bomb (`cost` points)" (default 100). Players with enough unspent donation points can buy one; they can hold any number. Also listed in the lodge points description.
- **Thieves event:** when the core thieves event is running (and the player is not an Elf protected by the thieves `elffriend` setting), a player holding bombs gets **Throw a Smoke Bomb**. One bomb is used; with probability 100 - `chancefail`% (default 80%) the player escapes back to the forest, otherwise they must **Stand and Fight**.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Smoke bomb cost in lodge points | 100 |
| chancefail | Chance the bomb does not work (0-100) | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasbomb | Smoke bombs held | 0 |

## Hooks
- `pointsdesc`: lodge points description.
- `lodge`: buy link.
- `footer-forest`: throw option during the thieves event.

## Database & files
None.

## Notes
- The buy and throw pages do not re-check points or bomb count; they rely on the links only being offered when valid.
