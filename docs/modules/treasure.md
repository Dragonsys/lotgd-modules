# Treasure Chest

`classic-lotgd/treasure.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** ShinobiIceSlayer
**Requires:** None declared (needs the Shinobi Legends `inventory` module and its items)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A forest event in which the player climbs a cliff to a treasure chest with a coloured lock and, if they carry a matching key item, opens it for a random reward (or death). Depends on the inventory system and on key/reward items existing in it.

## Resurrection compatibility
**Not planned for conversion.** Only matters with the Inventory system (`inventory`), which is not converted.

## What it does
- Forest event (weight 1). The player can **Climb the Cliff** or **Keep Going**.
- Climbing takes `steps` steps (default 3). The first step always succeeds; each later step has a 1 in 5 chance to fall, which ends the event (see Notes on damage).
- At the top the chest has a random lock colour out of seven. If the player owns the matching key item (e.g. "Red Key"), they can open it; they can also **Force Open** (nothing happens) or leave.
- Rewards by key:
  - **Red** – male: +1–5 charm; female: –1–5 charm.
  - **Black** – one "Specialty Elixir" item.
  - **Orange** – buff "Inner Warmth": defense ×1.2 for 50 rounds.
  - **Blue** – one "Health Elixir 1"–"6" item (lower numbers more likely).
  - **Green** – the player is killed.
  - **Gray** – meant to give a Talisman of Attack or Defense, but does nothing (see Notes).
  - **Purple** – a "Gold Nugget" item.

## Settings
| Setting | Description | Default |
|---|---|---|
| steps | Number of steps needed to reach top of the cliff | 3 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 1.

## Database & files
Uses `modules/inventory/lib/itemhandler.php` (`check_qty_by_name`, `add_item_by_name`, `remove_item_by_name`). Needs items named with colour codes, e.g. `` `$Red Key ``, `` `~Black Key ``, plus "Specialty Elixir", "Health Elixir 1–6", "Talisman of Attack/Defense", "Gold Nugget(Sm/Md/Lg)". None are created by the module.

## Notes
- The key is never used up: the removal call uses the undefined variable `$namename`, so the same key opens chests forever.
- `$painchance-e_rand(1,3);` is a typo for `=`, so falling never costs the intended 40% hit points.
- The lock colour is `gray` but the reward case is `grey`, so the gray key gives nothing.
- Missing `break`s in the purple case mean it always gives "Gold Nugget(Lg)".
- Green-key death sets `alive=false` without the usual death handling (no gold/experience loss, no news).
