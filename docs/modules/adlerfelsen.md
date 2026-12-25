# Der Adlerfelsen

`classic-lotgd/adlerfelsen.php` · **Category:** Forest · **Version:** 1.0 · **Author:** LordMontekar
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (anpera)

## Summary
A German-language forest location, "The Eagle Rock", where players can send all the gold they carry to the bank for a small fee, without going back to town.

## Resurrection compatibility
**Not planned for conversion.** It is a near copy of `bankeagle` (send the gold you carry to the bank from the forest), which is not planned either, adding only a flat fee.

## What it does
- Adds **A?Der Adlerfelsen** to the forest nav.
- On arrival a note explains that an eagle will carry the gold to the bank for a handling fee of `pay` gold (default 5).
- **Gold versenden** (send gold): the fee is subtracted, all remaining gold on hand is added to the bank, and gold on hand becomes 0. The player is returned to the forest.
- **Zurück** (back) returns to the forest.
- No daily limit; it can be used after every fight.
- All player text is German.

## Settings
| Setting | Description | Default |
|---|---|---|
| pay | Fee to send the gold to the bank | 5 |

## Player preferences
None.

## Hooks
- `forest` – adds the nav to the rock.

## Database & files
None.

## Notes
- The "can send" check is `gold > 0 || gold > pay`, so a player with less gold than the fee still gets the send link. Sending then puts a negative amount into the bank (e.g. 3 gold with a fee of 5 removes 2 gold from the bank). The "cannot pay" branch uses an undefined `$gold` and is never reached.
- An extra argument is passed to one `output()` call that has no placeholder; harmless.
- Gives free remote banking from the forest; weigh this against your bank and robbery modules.
