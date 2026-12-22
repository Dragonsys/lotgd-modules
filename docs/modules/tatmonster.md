# Tattoo Monster

`classic-lotgd/tatmonster.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** `petra` 1.0 (by Shannon Brown, core)

## Summary
A forest fight against a three-headed beast whose strength depends on how many tattoos the player has bought from Petra: more tattoos make it weaker. Winning gives a share of the player's experience; losing costs gold, experience and possibly charm, but not life.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one. It builds on the tattoos from Petra's parlour, and Petra is not planned either.

## What it does
- Forest event (chance 30). If `petra` is inactive, it only shows a rustling-bush message.
- The player can **Run** (lose 2x`mincharmloss` to 2x`maxcharmloss` charm, min 0, "scared by a cat") or **Wait**, which forces a fight with the monster (name from `name`, default Cerberus).
- Monster stats, using Petra's `tatpower` plus `grace` extra tattoos if the player has `dk` or fewer dragon kills:
  - If floor(tattoos) equals the player's DK count, or tattoos >= 8.4: HP = 1.1 x max HP - `hploss` x tattoos, attack/defense = 1.05 x player's.
  - Otherwise: HP = 1.5 x max HP - `hploss` x tattoos, attack/defense = 1.15 x player's.
  - If HP would be 10 or less, it becomes 1.2 x max HP. Level 10+: HP x1.05.
- **Victory**: gain experience x `expgain` (x0.8 at level 10+, x1.2 below level 6, +20 at level 1). HP floored at 1.
- **Defeat**: not killed (HP set to 1); lose 20% of gold if over 10 gold, lose experience x `expgain`, and 1 in 3 chance to lose `mincharmloss`-`maxcharmloss` charm.

## Settings
| Setting | Description | Default |
|---|---|---|
| mincharmloss | Minimum charm loss upon death | 1 |
| maxcharmloss | Maximum charm loss upon death | 10 |
| expgain | Experience multiplier (0-1) | 0.1 |
| hploss | HP to take the monster down per tattoo on the user | 10 |
| dk | Under what DK do users get "grace" tattoos (makes monster easier) | 10 |
| grace | How many tattoos to count as grace for low-DK players | 2 |
| name | Name of Tattoo Monster | Cerberus |

## Player preferences
None (reads `petra`'s `tatnumber` and `tatpower`).

## Hooks
- `forest` (event hook, chance 30): the encounter.

## Database & files
None. Includes `modules/petra.php` and calls `petra_calculate()` to update old tattoo data.

## Notes
- `$badguylevel` is computed but never used; the creature level is always player level + 1.
- No `tatmonster_dohook` function is defined (no regular hooks are registered, so it is not called).
- The "DK count equals tattoo count" condition is an odd balance rule kept from older versions (source comment says it should be changed).
