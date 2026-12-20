# Team Samui

`classic-lotgd/samui.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** ShinobiIceSlayer
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Naruto-themed forest event: three Kumogakure ninja (Karui, Omoi, Samui) ask about Uchiha Sasuke. The player can help, refuse, flee or fight; the fight scales with the player's level and can involve all three.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): a Naruto forest event with that series' characters.

## What it does
Forest event, weight 100. Choices:
- **Share your knowledge** – 50%: they thank you, and half of those times you get 100 gold. Otherwise they think you are lying and half of those times you lose a forest turn.
- **Refuse to help** – 1 in 3 they attack ("Defend yourself"), otherwise they leave you alone.
- **Run Away** – event ends.
- **Attack them** – multi-enemy fight:
  - level 1–5: Omoi or Karui (random);
  - level 6–10: Karui and Omoi;
  - level 11+: all three.
  - Enemies are one level above the player with stats derived from the player's level, dragon kills, attack/defence and max hitpoints.
- **Victory**: gain `experience`% (default 10%) of current experience.
- **Defeat**: the player is not killed; hitpoints set to 1 and `experience`% of experience lost.
- Developers get an "Escape to Village" nav during the fight.

## Settings
| Setting | Description | Default |
|---|---|---|
| experience | Percentage of experience won/lost after the fight | 10 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.

## Database & files
Uses `lib/battle-skills.php` and core `battle.php` (multi-enemy `enemies` stack with `lonestrider` option, as in 1.1.x).

## Notes
- Experience lost on defeat is not rounded, so the player can end up with a fractional experience value.
- The defeat text calls Omoi "Osoi".
