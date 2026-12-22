# Six's Super Six

`classic-lotgd/supersix.php` · **Category:** Inn · **Version:** 20070207 · **Author:** Sixf00t4
**Requires:** None
**Source:** supersix.zip from dragonprime-reborn.ca

## Summary
A scratch-off lottery card sold at the inn: six numbers 1–6 are compared with six scratched numbers and matches pay out gold.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert this scratch-off card.

## What it does
- Inn nav "Play Six's Super Six". Buying a card costs `cost` gold (100).
- Six target numbers and six scratched numbers are rolled (1–6 each); each position has a 1 in 6 chance to match.
- Payout by number of matches: 1 = 0.5x cost, 2 = 1x, 3 = 3x, 4 = 5x, 5 = 10x, 6 = 50x. Expected return is about 61% of the stake.
- `maxplays` is meant to limit cards per day.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxplays | Plays per day (0 = unlimited) | 0 |
| cost | Gold cost per card | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| totalplays | Plays today | 1 |
| scratch1–scratch6 | Target numbers on the card | 0 |
| scratchwin1–scratchwin6 | Scratched numbers | 0 |

## Hooks
- `inn` (registered as `Inn`) – card nav.
- `newday` – resets `totalplays`.

## Database & files
None.

## Notes
- `totalplays` is never incremented, so `maxplays` has no effect.
- `get_module_pref(scratch1)` etc. use bare constants: fatal on PHP 8.
- The number of matches goes to the payout page in the query string, and that page trusts it rather than counting again.
