# Throw Produce

`classic-lotgd/throwstuff.php` · **Category:** Village · **Version:** 1.1 · **Author:** Eth
**Requires:** stocks (Village Stocks, core)
**Source:** throwstuff.zip from dragonprime-reborn.ca

## Summary
Adds a produce peddler next to the core Village Stocks: players pay gems to throw rotten vegetables at whoever is in the stocks, which costs the victim a point of charm.

## Resurrection compatibility
**Not planned for conversion.** A few lines added to `stocks`, which is not planned.

## What it does
- In the capital's village description, when someone (other than the player) is in the stocks and the player has not thrown anything today, a "take a look?" link appears.
- The peddler offers tomato, cabbage, squash or onion for `throwcost` gems (default 1), or dumping a whole bucket for `bucketcost` gems (default 3; only offered if the player can afford it).
- Throwing posts a news line, marks the victim, and uses up the player's one throw for the day.
- On the victim's next new day they lose 1 charm (once, however many things were thrown).

## Settings
| Setting | Description | Default |
|---|---|---|
| throwcost | Cost in gems to throw items | 1 |
| bucketcost | Cost in gems to dump bucket | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| thrownyet | Has user thrown something today | 0 |
| thrownat | Has user had something thrown at them | 0 |

## Hooks
- `village-desc` – peddler text and link (capital only).
- `newday` – charm loss for victims, resets `thrownyet`.

## Database & files
No tables. Reads the `stocks` module's `victim` setting and the victim's name from `accounts` (cached under the key `stocks`).

## Notes
- The throw step never looks at the player's gems again. It counts on the look page offering only links the player can afford.
- Charm can go below 0 for the victim.
