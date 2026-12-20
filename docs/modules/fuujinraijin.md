# Fuujin & Raijin

`classic-lotgd/fuujinraijin.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel, based on tatmonster by Sichae
**Requires:** petra 1.0, inventory 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Naruto-themed rework of the core Tattoo Monster event: the food-obsessed brothers Fuujin and Raijin ambush the player. The player can flee, bribe them with food from the inventory, or fight both at once; tattoos from Petra make the fight easier.

## Resurrection compatibility
**Not planned for conversion.** Naruto or Bleach content for a system that is not converted or not planned.

## What it does
- Forest event, weight 1 (rare). If `petra` is inactive it only shows a rustling-bushes message.
- **Run:** a stray cat appears; the player loses 2x(`mincharmloss`–`maxcharmloss`) charm (default 2–20).
- **Wait:** the brothers surround the player. Options: Fight, and "Offer food from your backpack" if the player carries any of 11 food items (apple, cabbage, dried fruit, fruit bowl, ramen bowls, seafood ramen, orange, shish kabob, instant ramen).
  - Offer all: works if the player has more than 10 food items (all are eaten), else fight.
  - Offer half (needs at least 1 item): only possible to succeed with 20+ items, then 50%.
  - Offer a quarter (needs 4+): only possible with 40+ items, then 50%.
- **Fight:** two enemies built from the player's own stats like the tattoo monster: HP 1.5x max HP (1.1x if the player has 8.4+ tattoo power or tattoo power equals their DKs) minus `hploss` per tattoo, attack/defense +15% (or +5%); Fuujin gets +3 attack/defense, Raijin +100 HP. Players at or below `dk` DKs count `grace` extra tattoos. When one brother dies, the other's attack doubles (AI scripts).
- **Win:** experience = current experience x `expgain` (default 10%), adjusted by level (x0.8 above 9, x1.2 below 6, +20 at level 1).
- **Lose:** the player is left alive at 1 HP, loses 20% of gold (if over 10) and `expgain` of experience; 1 in 3 chance of losing `mincharmloss`–`maxcharmloss` charm.

## Settings
| Setting | Description | Default |
|---|---|---|
| mincharmloss | Minimum charm loss upon death | 1 |
| maxcharmloss | Maximum charm loss upon death | 10 |
| expgain | Experience multiplier (0–1) | .1 |
| hploss | HP taken off the monster per tattoo | 10 |
| dk | Below this DK users get "grace" tattoos | 10 |
| grace | Tattoos counted as grace for low-DK players | 2 |
| name1 | Name of monster 1 | `yF`muujin |
| name2 | Name of monster 2 | `yR`maijin |

## Player preferences
None (reads `tatnumber` and `tatpower` from `petra`).

## Hooks
- Event hook `forest`, chance 1.

## Database & files
- `modules/fuujinraijin/fuujin.php`, `raijin.php`: enemy AI scripts (double attack when the brother dies).
- Images `modules/fuujinraijin/*.jpg`; `modules/fuujinraijin/fuujinraijin/` is a duplicate copy of the same images.
- Uses `modules/petra.php` (`petra_calculate()`) and `modules/inventory/lib/itemhandler.php`.

## Notes
- Expects the Shinobi Legends `modules/petra.php`; the repo has a different file at that path.
- On defeat the "they eat ALL your edible items" text appears but `$inv`/`$amount` are undefined there, so no food is removed.
- The picture logic counts the top-level fight array (always 2 entries), so it always shows the two-brother picture.
- Can also be started on purpose through `forest_ops` ("Hunt!").
