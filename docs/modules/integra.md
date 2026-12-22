# Integra the Tailor

`classic-lotgd/integra.php` · **Category:** Village · **Version:** 0.1 · **Author:** Chris Vorndran
**Requires:** None
**Source:** integra.zip from dragonprime-reborn.ca

## Summary
A village shop where players pay gems to rename their current weapon or armour. The name does not carry over when the item is replaced (by design).

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- **Village nav** "Integra's Tailoring" (market section) in `integraloc` for players with at least `mindk` dragon kills.
- With at least `cost` gems the player can choose "Tailor: <weapon>" or "Tailor: <armor>". While Integra works, his fox cubs do one of (1/3 each): steal level × dragon kills gold, scratch for level HP, or give a "Fox Fluffballs" buff (defense ×1.05 for 10 rounds, +5 rounds if already active).
- The player types a new name; `cost` gems are deducted and the weapon/armour name is replaced (colour codes allowed; a `` `0 `` reset is appended).

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Cost in gems for a weapon/armor name | 5 |
| mindk | Minimum DK before the shop appears | 0 |
| integraloc | Where Integra appears | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| weapon | Weapon name (only used to pre-fill the form; never set) | empty |
| armor | Armor name (only used to pre-fill the form; never set) | empty |

## Hooks
- `village` – shop nav.
- `changesetting` – follows a village rename.

## Database & files
None.

## Notes
- The fox gold theft and scratch have no floor, so gold can go negative and HP can drop to 0 or below without the player dying.
- The rename step does not re-check gems; it relies on the nav only being offered with enough gems. The rename is not length-limited by the module (the database column truncates it).
- The confirmation texts mention the wrong item (weapon text says armour and vice versa).
