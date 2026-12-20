# Morna, a Sandeman W'woman

`classic-lotgd/morna.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Coding by Silverfox, text and Sandeman race by Ann Wilson
**Requires:** None
**Source:** morna.zip from dragonprime-reborn.ca

## Summary
A forest encounter with a warrior woman grooming a "black unicorn". Attacking her is instant death; being polite earns either a large experience boost or gold and gems.

## What it does
Forest special event (chance 100). Choices:
- **Depart** – nothing happens.
- **Attack her** – the player dies instantly, loses all gold on hand, and a news line is posted.
- **Admire the unicorn** – she introduces herself and offers a sparring match:
  - **Test your skill** – gain 25% of current experience; costs 1 forest turn.
  - **No, thank you** – she gives 50 x level gold and 1 + round(level / 2) gems; costs 1 forest turn.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.

## Database & files
None.

## Notes
- The rewards are generous for a chance-100 event: +25% experience, or e.g. 750 gold and 9 gems at level 15, with no daily limit.
- Forest turns are decremented without checking for 0, so they can go negative.
- `if ($op==depart)` uses a bare constant name (notice on old PHP, error on PHP 8, which breaks the Depart option).
- The spar/decline branches never clear `specialinc`; the core falls back to the forest because no navs are added.
