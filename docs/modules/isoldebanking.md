# Isolde Banking

`classic-lotgd/isoldebanking.php` · **Category:** Forest · **Version:** 0.9 · **Author:** Gucky2000
**Requires:** None
**Source:** isoldebanking.zip from dragonprime-reborn.ca

## Summary
A forest nav to call Isolde, an Elwetritsche (a Palatinate folklore bird), who carries all the player's gold to the bank, with a small chance of mishaps.

## Resurrection compatibility
**Not planned for conversion.** Isolde carries your gold to the bank from the forest, skipping the trip that makes carrying gold risky, so the forest banking set stays out.

## What it does
- **Forest nav** "Calling for Isolde" for players with at least `dklimit` dragon kills. The first call shows an introduction.
- Each call (no daily limit), if the player has no bank debt:
  - 90%: all gold on hand is deposited.
  - 10%: a mishap, one of five equally likely:
    1. She does not come; lose 1 forest turn.
    2. She trips; 90% of the gold reaches the bank.
    3. She trips and finds extra; 110% of the gold is deposited.
    4. She forgets the name: the gold goes to a random account (the recipient gets a system mail); if the random account is the player's own, it is deposited normally.
    5. She is too tired; nothing happens.
- Players with a negative bank balance are refused.

## Settings
| Setting | Description | Default |
|---|---|---|
| dklimit | Minimum dragon kills to call Isolde (0 = everyone) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| firstseen | Has seen the introduction | 0 |

## Hooks
- `forest` – nav.

## Database & files
Updates `accounts` for the random-recipient mishap (`SELECT * ... ORDER BY rand()` over the whole table).

## Notes
- Uses unquoted array keys like `$session[user][gold]`, which are fatal "undefined constant" errors on PHP 8.
- The turn loss in mishap 1 does not check for 0 turns.
- The help text says "set to 0 to deactivate", but 0 actually makes the nav available to everyone.
