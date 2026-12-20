# Sicilian Encounter (a PrincessBride Parody)

`classic-lotgd/sicilian.php` · **Category:** Forest Specials · **Version:** 1.81 · **Author:** Jake Taft (Zanzaras)
**Requires:** None (uses alignment if active)
**Source:** Sicilian Module.zip from dragonprime-reborn.ca

## Summary
A Princess Bride parody forest event: a Sicilian kidnapper challenges the player to a battle of wits over two glasses of wine, one poisoned. The player may win treasure, be poisoned and lose resources, or die.

## What it does
- Forest event (chance 100). Choices: drink the wine on **His side** or **Your side** of the table, or **Leave**.
- Both glasses have identical odds (roll 1-5):
  - 1 (20%): the player dies and loses all gold.
  - 2-3 (40%): the Sicilian dies; the player finds `sicilianwingold` x level gold, `sicilianwingems` gems, or both (1 in 5), plus a news entry.
  - 4-5 (40%): poisoned; HP drops to 10% and the player loses `sicilianloseturns` turns, `sicilianlosegold` gold and `sicilianlosegems` gems (-1 = all).
- With the alignment module active, drinking (any outcome) gives +`siciliangood` alignment; leaving gives -`sicilianevil`.

## Settings
| Setting | Description | Default |
|---|---|---|
| sicilianwingold | Gold found on a win (x player level) | 50 |
| sicilianwingems | Gems found on a win | 3 |
| sicilianlosegold | Gold lost when poisoned (-1 = all) | -1 |
| sicilianlosegems | Gems lost when poisoned (-1 = all) | 3 |
| sicilianloseturns | Turns lost to poison (-1 = all) | 4 |
| siciliangood | Alignment gained for trying to rescue the princess (0-10) | 5 |
| sicilianevil | Alignment lost for leaving (0-10) | 5 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None. Includes `modules/alignment/func.php` when alignment is active.

## Notes
- **Bug:** the poison branch tests `if ($session['user']['turns'] = 0)` and `if ($session['user']['gold'] = 0)` (assignment, not comparison). Whenever `sicilianloseturns` or `sicilianlosegold` is positive, the player actually loses all turns or all gold, and the "lost N" message is not shown. Gems use `==` and work correctly.
- The file starts with a short open tag `<?`, so it fails to load where `short_open_tag` is off.
- The two wine choices are copy-pasted and behave identically.
