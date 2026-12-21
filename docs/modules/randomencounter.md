# Random Encounter

`classic-lotgd/randomencounter.php` · **Category:** Forest Specials · **Version:** 0.0.1 · **Author:** Chris Vorndran, modified by MarcTheSlayer
**Requires:** None
**Source:** randomencounter_v0.0.1.zip from dragonprime-reborn.ca

## Summary
A forest event where the player pokes a bush, startles a sleeping (offline) player, and the two swap weapons in the scuffle. The victim is sent a mail. A modified version of `randop` that also swaps weapon damage and value.

## Resurrection compatibility
**Not planned for conversion.** It swaps weapons with a sleeping player, and its update query has an SQL injection through the weapon name.

## What it does
- Forest event, weight 100. Choices:
  - **Be a Hero:** a random offline player in the same location is picked. The two players swap weapon name, weapon damage and weapon value, and both attack values are adjusted. The victim gets a "Witness Report!" system mail, and a news item is posted. If no offline player is found, the player gets "Simple Simon"'s Rusty Wood-Chopping Axe (damage 12, value 6840).
  - **Wuss Out:** +1 experience.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` — chance 100.

## Database & files
Reads and updates `accounts` (weapon, weapondmg, weaponvalue, attack) of the victim.

## Notes
- **Balance:** a low-level player can take a much better weapon from a high-level offline player (or the fallback damage-12 axe), and the victim loses it without any action. Offline players include inactive and NPC accounts.
- The update query inserts the player's weapon name and location without escaping; a weapon name containing an apostrophe (possible from custom-weapon modules) breaks the query or allows SQL injection.
- Weapon damage is swapped but armour is untouched; the victim's attack is recomputed from their stored attack, which can drift if other buffs/modules alter `attack`.
