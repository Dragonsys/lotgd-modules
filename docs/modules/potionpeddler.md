# Potion Peddler

`classic-lotgd/potionpeddler.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel, text by Gyururu
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A forest peddler who sells potions for gems that permanently raise (or lower) maximum hitpoints. Two rare potions appear on some days.

## What it does
- **Forest event** (weight 100). "See what he wants" shows the potions. "Leave" or "walk away" ends the event.
- Potions (all prices in gems). "Leftover HP" means max HP − level×10.
  - **Green** (1 gem): +1 permanent max HP, and half the time also +20 current HP.
  - **Red** (3 gems, needs leftover HP ≥ 4): 60% +5 permanent max HP; otherwise −5 max HP, with a 25% chance of −20 current HP (if above 20).
  - **Black** (5 gems, needs leftover HP ≥ 10): 50% +10 max HP. Otherwise a 1/3 chance of death (all gold lost, -10% experience), else −10 max HP.
  - **Glowing** (10 gems, only when `available_glowing`): +5 max HP.
  - **Rainbow** (3 gems, offered only when leftover HP > 30 and `available_rainbow`; needs ≥ 10 to buy): about 19% +1–10 max HP, 20% −1–10 max HP, 20% lose a forest fight, 10% a 40-round buff (+5% attack and defense), about 31% death.
- **Daily** (`newday-runonce`): each rare potion has a 30% chance to be available that game day.

## Settings
| Setting | Description | Default |
|---|---|---|
| available_glowing | Is the glowing potion here today? | Yes |
| available_rainbow | Is the rainbow potion here today? | Yes |

## Player preferences
None.

## Hooks
- `newday-runonce`: rolls the rare-potion availability.
- Event hook `forest`: always weight 100.

## Database & files
None.

## Notes
- There is no per-day purchase limit, and the event has a fixed high weight. Gems convert directly into permanent max HP (green: 1 gem per max HP, glowing: 2 gems per max HP), which is a strong progression shortcut.
- Gem checks happen when the "Take this potion" nav is offered, not when buying. Forced navigation keeps this safe in practice.
- Death sets `alive` to 0 and gives a village nav, which core redirects to the Shades.
