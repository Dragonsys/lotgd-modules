# The Haunted Museum

`classic-lotgd/haunted.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Lurch
**Requires:** None
**Source:** haunted.zip from dragonprime-reborn.ca

## Summary
A forest event where the player falls into an underground museum and picks a door: small gold or charm rewards, a long-lasting combat buff, or a tough mummy fight. The code uses bare array keys that are fatal on PHP 8.

## What it does
Forest special event (weight 100). Announces in the news that the player found the museum, then:
- **Look for another way out**: -1 charm and a mocking news line.
- **Left door** (1/3 each):
  - A mummy attacks (must fight).
  - Gold trinkets: level x 50 gold.
  - Weapon cleaner: buff "Blue-Glow", 15 rounds, enemy defense x0.5, survives new day.
- **Right door** (1/3 each): gold watch worth level x 15 gold; lipstick, +1 charm; or simply back to the forest.
- **Museum Mummie fight**: level +2, attack 1.5x the player's attack, HP 2.25x the player's max HP. "Run" never works.
  - Win: +12% of current experience.
  - Lose: the player dies, loses all gold on hand and 10% experience, and graveyard fights are cut by 25%.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- `$session[user][specialinc]` and `$session[user][experience]` use unquoted keys; PHP 8 treats these as undefined constants and throws a fatal error, breaking the event at its first line.
- The mummy's defense uses `$session['user']['defence']` (misspelled), which is undefined, so the mummy has 0 defense.
- Blue-Glow and other text contain a broken non-UTF-8 character.
- `page_header()` is called inside the event.
