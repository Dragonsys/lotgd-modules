# Mischief and Mayhem, Attorneys-at-Law

`classic-lotgd/mephisto.php` · **Category:** Village · **Version:** 1.0 · **Author:** Silverfox
**Requires:** The core `bounty` table (from the Dag Durnick bounty module)
**Source:** mephisto.zip from dragonprime-reborn.ca

## Summary
A village law office where a devilish lawyer removes all bounties on the player's head for one gem.

## What it does
- Adds "Mischief and Mayhem, Attorneys-at-Law" to the market nav of `mephistoloc`.
- Walk-through story (street, waiting room with Miss Demeanor, back office with Faustus Mephistopheles). He offers to remove the bounty on the player for 1 gem.
- **Pay the fee**: every row in the `bounty` table targeting the player is set to `status=1` (closed). The gem is only deducted if the player has more than 1 gem.
- **Flee / Leave**: closing flavour text and return to the village. Players with 0 gems instead get a "you waste my time" message.

## Settings
| Setting | Description | Default |
|---|---|---|
| mephistoloc | Where the office appears | game village name |

## Player preferences
None declared (an undeclared pref `refresh` is reset each new day and never used).

## Hooks
- `newday` – resets the unused `refresh` pref.
- `village` – office link.
- `changesetting` – follows a village rename.

## Database & files
Updates the `bounty` table (`UPDATE bounty SET status=1 WHERE target=<acctid>`).

## Notes
- Because the pay branch only subtracts the gem when gems > 1 and is checked before the zero-gem branch, players with 0 or 1 gems get bounties removed for free. The office does not check whether there is a bounty at all, so players without one still pay.
- Closed bounties are not refunded to whoever placed them; there is no limit on how often this can be used.
- No location check on the run page and no daily limit.
- `require_once("common.php")` at the top of the module file is unnecessary.
