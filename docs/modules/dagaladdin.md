# Aladdin's Lamp

`classic-lotgd/dagaladdin.php` · **Category:** Quest · **Version:** 1.2 · **Author:** Lightbringer - based on Dag's Quests by Sneakabout, debugged by DaveS
**Requires:** dagquests 1.1 (by Sneakabout)
**Source:** dagaladdin0.zip from dragonprime-reborn.ca

## Summary
A quest offered by Dag Durnick in the inn (through the dagquests framework): search old ruins for an artifact guarded by a Djinn, for a gold and gem reward. Available once per dragon kill to mid-level players.

## What it does
- **Offer:** when asking Dag for work, players between `lampminlevel` and `lampmaxlevel` (default 8–14) who have not done the quest this DK are offered it (accept, or refuse back to the inn).
- **Search:** while the quest is active, the village City Gates section shows "Search the ruins!" (needs at least 1 forest turn; each search costs 1 turn). Outcomes on 1–10:
  - 1–2: nothing.
  - 3–4: +200 gold.
  - 5: +3 charm.
  - 6: asp bite, −1 attack.
  - 7–10: the Djinn (level +2, 1.17× player attack, 1.1× defence, 1.2× max HP) with a 20-round "Elemental Blast" buff (4 minions, up to player-level damage each).
- **Victory:** experience × (`lampexp` − 1) (default +4%), `rewardgold` gold (1000) and `rewardgems` gems (2), a news line; the quest is complete.
- **Defeat:** the player dies, loses all gold and 10% experience; the quest stays active so they can try again.
- If a player with the quest active levels past `lampmaxlevel`, the next new day announces someone else found it and the quest is closed. Status resets at each dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| lampminlevel | Minimum level for this quest (1–15) | 8 |
| lampmaxlevel | Maximum level for this quest (1–15) | 14 |
| lampexp | Quest experience multiplier (1.01–1.1) | 1.04 |
| rewardgold | Gold reward | 1000 |
| rewardgems | Gem reward | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| aladdinstatus | Quest progress (0 none, 1 active, 2 done, 4 lost) | 0 |

## Hooks
- `village` – "Search the ruins!" link.
- `dragonkilltext` – resets the quest.
- `newday` – closes the quest if the player is over the maximum level.
- `dagquests` – offers the quest in Dag's job list.

## Database & files
None.

## Notes
- The village hook's `if` (capital city check) has no braces, so it only covers the `tlschema()` call; the search link is added in every village, not just the capital.
- The −1 attack from the asp is a direct stat change with no cap; repeated searches can drain attack until the next dragon kill.
- The gem wording is reversed ("1 gems", "2 gem").
