# Meet the Kirin (Chinese New Year)

`classic-lotgd/chinesenewyear.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (uses `inventory` for some rewards)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A seasonal forest event: the player finds a scale and is attacked by the Kirin, a legendary beast. Win for a red-packet reward. It is once per character and has no date check, so it runs all year until every player has had it.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- Forest event, chance 100 until the player has had it (`hadevent`).
- **Leave** at either of the first two steps ends it with no effect (and it can come back).
- **Lie down and investigate → Pick it up → Defend yourself:** fight the Kirin (player's level, attack + DKs/2, player's defence, HP = max HP + DKs to 9×DKs). A "Kirin Flames" buff hits the player each round for the whole fight. The picture `modules/chinesenewyear/Nian.jpg` is shown above the fight.
- **Win** (red packet, one of six at random): 1000 gold; 2–4 gems; or, with the Shinobi Legends `inventory` module, "Health Elixir 2–4", "Talisman of Defense", "Talisman of Attack" or "Specialty Elixir" (nothing if inventory is inactive). News line.
- **Lose:** all gold lost, player left with 1 HP (not killed), sent to the village. News line.
- Win or lose sets `hadevent`; nothing resets it.
- Developers get an "Escape to Village" link during the fight.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hadevent | Has the user had this event | 0 |

## Hooks
- Event hook `forest` – chance 100 until `hadevent` is set.

## Database & files
- `modules/chinesenewyear/Nian.jpg` (used), `kirin.gif` (unused).
- Item rewards use `modules/inventory/lib/itemhandler.php` (`add_item_by_name`) and need items with those exact names.

## Notes
- To run it again next year an admin must clear `hadevent` for all players; to keep it seasonal, deactivate the module outside the holiday.
- The flame damage uses `log(...)^2`, which in PHP is a bitwise XOR, not a square; it still yields a small number.
