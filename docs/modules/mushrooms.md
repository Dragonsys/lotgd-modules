# Mushroom Forest Event

`classic-lotgd/mushrooms.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Shannon Brown, based on mushstrength by RPGSL
**Requires:** None (optional: food)
**Source:** mushrooms.zip from dragonprime-reborn.ca

## Summary
A rewrite of the Mushroom Strength event: the player finds a mushroom patch and may take a bite. Usually it heals them (sometimes +1 attack); occasionally it poisons them and ends their fighting for the day. It also appears in the gardens.

## Resurrection compatibility
**Not planned for conversion.** A rewrite of `mushstrength`, which is not planned.

## What it does
Event in the forest and the gardens (chance 100 each).
- **Leave them alone** – nothing happens.
- **Take a bite** – costs 1 forest turn, then roll 1–4 (a 1 is re-rolled to 2–4 for players with fewer than `minDK` dragon kills):
  - 1 (poison): forest turns set to 0; lose 1 attack if attack is above the player's level, otherwise hitpoints drop to 20%.
  - 2: full heal and +1 attack.
  - 3–4: full heal.
- If the `food` module is active, poison adds 0.3 to its `weak` value and a good mushroom removes 0.3, then reapplies the food buff.

## Settings
| Setting | Description | Default |
|---|---|---|
| minDK | Minimum DKs before the bad result can happen | 2 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.
- Event hook `gardens` – chance 100.

## Database & files
None. Includes `food.php` (the food module) at load time when that module is active.

## Notes
- The +1 attack and the -1 attack both last until the next dragon kill, although the text calls the loss "temporary".
- With chance 100 in both forest and gardens and a 25% attack gain, this is a steady source of attack points (expected +0.25 per bite, at one forest turn each).
- `get_module_pref("feather","kitchen")` is read and never used. `debug()` output remains.
