# Robin Hood and his band of Merry Men

`classic-lotgd/robinhood.php` · **Category:** Forest Specials · **Version:** 1.46 · **Author:** Lonny Luberts, fixes by SexyCook
**Requires:** None (uses alignment, altcurrency if present)
**Source:** robinhood.zip from dragonprime-reborn.ca

## Summary
A forest event where Robin Hood demands the gold of wealthier players and gives it to players with empty bank accounts. Players can fight four Merry Men in a row for experience; beating all four stops the event for that player until their next dragon kill.

## What it does
- Forest event, weight 100. Players who have won all four fights skip it.
- If gold on hand plus in the bank is under 500 (or gold on hand is 0), the band waves and leaves.
- Otherwise:
  - **Give them your gold:** all gold on hand is taken; alignment +1.
  - **Fight them:** sequential fights against Friar Tuck, Will Scarlet, Little John and Robin Hood (stats scale with level). Wins give 1/10, 1/9, 1/8, 1/7 of current experience and move to the next fight; the final win adds a news line and alignment -2. Losing takes 10% experience and leads to the robbery with alignment -2.
- **Robbery:** the gold is split among accounts with no gold in the bank, credited to their bank and mailed to them. 25% of each alt-currency balance is also taken. If the player is left at 1 HP, Robin throws back a potion restoring 10–100% of max HP.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| wonfight | Fights won in the chain (0–4) | 0 |

## Hooks
- `dragonkill`: resets `wonfight`.
- Event hook `forest`: weight 100.

## Database & files
Reads all `accounts` and updates `goldinbank` of recipients by login.

## Notes
- The recipient count loop can leave `$num` at 0, so `round($loot/$num)` divides by zero, a fatal error on PHP 8.
- The creature attack uses `$session['user']['atack']` (typo), and Robin's fight has `$$userattack`, so the Merry Men's attack is much lower than intended.
- Only gold on hand is taken although bank gold counts toward the 500 threshold.
