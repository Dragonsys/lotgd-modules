# Keeper of the Keys

`classic-lotgd/keykeeper.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** ShinobiIceSlayer
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A forest event in castle ruins where the player can fight the Keeper of the Keys to win one of seven coloured key items, or explore a side room for small rewards or a curse. Needs the inventory module and key items set up.

## Resurrection compatibility
**Not planned for conversion.** The key items it fights for need the Inventory system (`inventory`), which is not converted.

## What it does
Forest event, weight 20. Choices:
- **Climb the Stairs** – fight the Keeper (level +1; attack and defence = level + 2×DK; HP 50 + 20×level).
  - Win: "Take a Key" gives a random one of Red, Black, Orange, Blue, Green, Gray, Purple Key, unless the player already has that colour (then nothing) or already holds `maxkeys` keys.
  - Lose: lose `experienceloss`% (default 10%) of experience and all gold, sent to the shades.
- **Check the side room** – one of four (25% each):
  - Exit back to the forest, nothing happens.
  - Old man: "Blindness" buff, attack × 0.8 for 20 rounds.
  - Treasure: level × 1–20 gold and 0–2 gems.
  - The Keeper finds you: forced fight as above.
- **Run away** – nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name (coloured) of the Key Keeper | `` `4K`~eeper `4o`~f `4t`~he `4K`~eys `` |
| experienceloss | Percent of experience lost on defeat (1–100) | 10 |
| maxkeys | Maximum keys a player may hold | 7 |

## Player preferences
None.

## Hooks
- Event hook `forest` – weight 20.

## Database & files
Uses `modules/inventory/lib/itemhandler.php` (Shinobi Legends inventory helper). Items named exactly `` `$Red Key ``, `` `~Black Key ``, `` `qOrange Key ``, `` `1Blue Key ``, `` `2Green Key ``, `` `)Gray Key ``, `` `5Purple Key `` must exist in the item table.

## Notes
- After a win, "Leave him" links to `op=leave`, which has no handler: the event prints nothing and `specialinc` stays set, so the player may be left without navigation.
- On defeat the module does not set `alive=0`; the player has 0 HP but is still "alive", so the shades link sends them back to the village.
- A global function `countkeys()` is declared without the module prefix and could clash with another module.
- What the keys unlock is handled by other Shinobi Legends modules, not here.
