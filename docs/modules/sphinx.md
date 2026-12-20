# The Sphinx

`classic-lotgd/sphinx.php` · **Category:** Travel Specials · **Version:** 1.03 · **Author:** Enhas
**Requires:** cities 1.0
**Source:** sphinx.zip from dragonprime-reborn.ca

## Summary
A travel event where a Sphinx blocks the road between cities and demands a fight. Winning gives experience and a gem or gold; losing costs gold or gems and experience. Felyne-race players are waved through with a gift.

## What it does
- Travel event with weight 80 when `cities` is active.
- **Felyne players** (race exactly `Felyne`, if `favorfelyne` is on): the Sphinx gives either 2 gems or level x 75–150 gold and fully heals them. The event ends.
- **Everyone else:** choose **Challenge the Sphinx** or **Run away** (back to the village they left).
- **Fight:** Sphinx level = player level+2, attack 1.2x and defence 0.8x the player's, HP 1.1x the player's max HP.
  - Win: gain `takeexpamount`% of current experience, then either 1 gem or level x 25–75 gold, and a full heal.
  - Lose: the player is not killed; HP is set to 1 and they are sent back to the village. The Sphinx takes either `takegems`% of gems or `takegold`% of gold on hand (one or the other, at random), and `takeexpamount`% of experience if `takeexp` is on.

## Settings
| Setting | Description | Default |
|---|---|---|
| favorfelyne | Does the Sphinx let Felynes pass immediately | 1 |
| takegold | Percent of gold the Sphinx can take on battle loss (0–75) | 50 |
| takegems | Percent of gems the Sphinx can take on battle loss (0–10) | 5 |
| takeexp | Will the Sphinx take experience on battle loss | 1 |
| takeexpamount | Percent of experience won or lost in battle (0–15) | 5 |

## Player preferences
None.

## Hooks
- Event hook `travel` – chance 80 if `cities` is active.

## Database & files
None.

## Notes
- With default settings, gem loss rounds to 0 unless the player carries at least 10 gems.
- There is no daily limit; the event can occur on any trip.
