# The Mad Hatter

`classic-lotgd/madhatter.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** CortalUX
**Requires:** None (optional tie-in with haberdasher)
**Source:** madhatter.zip from dragonprime-reborn.ca

## Summary
A once-per-day forest event with a mad dwarf in a giant hat. The player can try to edge away (mostly bad outcomes), fight him for gold, or, if the Haberdasher module is active, pay him all their gold to enlarge their hat.

## Resurrection compatibility
**Not planned for conversion.** A once-per-day forest event with little to it; its hat enlargement needs `haberdasher`, which is not planned.

## What it does
- Forest event with chance 100 until the player has seen him today (`hatter` pref, reset at new day).
- Choices:
  - **Edge away:** rolls 1–10.
    - 1–4: knocked out, then one of three equal outcomes: lose all gold and gain 1 gem; gold set to exactly 100 and gain 1 gem; or lose all gold and all gems.
    - 5–7: he attacks (fight below).
    - 8–10: knocked into a river: gain 1 gem, hit points set to 5.
  - **Buy a hat** (only if `haberdasher` is active): if the player has less than `cost` gold he attacks. Otherwise a 1–100 roll against `fail`:
    - Fail: the haberdasher hat value (`hatgold`) loses 5%; if it drops to or below haberdasher's `lowesthat` the hat becomes worthless (0).
    - Success: hat size is recalculated as if all gold on hand were added to the hat's value, using haberdasher's `sizebase` and `lowesthat`.
    - Either way all gold on hand is taken.
  - **Attack:** fight against a level (player level - 1) Mad Hatter with the player's own attack and defense and 75% of their max hit points. Running is not possible.
    - Win: healed to full, 1500–3000 gold, news entry. No experience.
    - Lose: dies, loses all gold on hand and 10% experience.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Minimum gold needed for the hatter to enlarge your hat | 1900 |
| fail | Percent chance the hat enlargement fails | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hatter | Seen the Mad Hatter today | 0 |

## Hooks
- `newday` – resets `hatter`.
- Event hook `forest` – chance 100 unless `hatter` is set.

## Database & files
- Reads and writes the `haberdasher` module's `hatgold` and `hatsize` prefs and reads its `lowesthat` and `sizebase` settings.
- `modules/madhatter/readme.txt` – generic install note (copy and activate).

## Notes
- The "Buy a hat.." nav label passes `get_module_setting('percent')`, a setting this module does not have, so the label has an empty argument.
- On a successful enlargement only `hatsize` is updated; `hatgold` is not raised to the new total, so the hat's stored value and size get out of step with haberdasher.
- On a failed enlargement with no existing hat (`hatgold` 0) nothing happens to the hat but all gold is still taken.
- The "river" outcome sets hit points to 5 even if the player had fewer.
- Victory heals to full and gives no experience.
