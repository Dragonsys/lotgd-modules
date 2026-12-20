# The Squirrel Lady

`classic-lotgd/squirrellady.php` · **Category:** Forest Specials · **Version:** 1.4 · **Author:** CortalUX
**Requires:** None
**Source:** squirrellady.zip from dragonprime-reborn.ca

## Summary
A two-part event: in the village a mad lady (Lady Kate Grillet) complains that squirrels stole her bird feeder; later the same day the player may meet the squirrels in the forest and fight or bribe them. Winning pays a large gold reward.

## What it does
- **Village event** (weight 100, once per day): flavour text only; marks that the player has met the lady.
- **Forest event** (weight 100, only after meeting the lady that day, once per day): three squirrels with a bird feeder. Choices:
  - **Hunt them down** – fight "Evil Squirrels" (level-1, same attack/defence as the player, 75% of the player's max HP; running is impossible).
    - Win: full heal, 1500–3000 gold, news.
    - Lose: death, all gold on hand lost, 10% experience lost, news.
  - **Try to bribe them** – random 1–10:
    - 1–4: one of three outcomes – lose all gold and gain 1 gem; gold set to exactly 100 and gain 1 gem; or lose all gold and all gems.
    - 5–7: the squirrels attack (fight as above).
    - 8–10: gain 1 gem, HP set to 5.
- Both flags reset at new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| damn | The lady's exclamation (uppercased automatically) | Damn |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| squirrelLady | Seen the Lady this new day | 0 |
| squirrels | Seen the Squirrels | 0 |

## Hooks
- Event hook `village` – chance 100 if the lady has not been met today.
- Event hook `forest` – chance 100 only after meeting the lady and not yet seeing the squirrels.
- `newday` – resets both flags.

## Database & files
No tables. `modules/squirrellady/README.TXT` has the version history (its description mentions a "vault for a Clan", a copy-paste error).

## Notes
- Both events have weight 100, so once the lady is met the squirrels are very likely to show up.
- The bribe outcome "lose all gold and all gems" can be very costly for a wealthy player; the win reward (1500–3000 gold) does not scale with level.
- The 8–10 bribe outcome sets HP to 5, which heals a player who had fewer than 5 HP.
