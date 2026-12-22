# Halloween XP (timelocked)

`classic-lotgd/halloween_xp.php` · **Category:** Holidays|Halloween · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Gives a percentage experience bonus on forest victories during a date range and shows a "Happy Halloween" buff as a reminder.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- Only between `partystart` 00:00 and `partyend` 00:00 of the current year (so the end day itself is excluded).
- **Forest victory:** adds `xpmod`% (default 10%) of the fight's experience, plus 1, and prints the bonus.
- **New day:** applies a cosmetic buff named by the settings with unlimited rounds and no effect.

## Settings
| Setting | Description | Default |
|---|---|---|
| xpmod | Percentage of the XP bonus (0–100) | 10 |
| partystart | Start date MM-DD | 10-29 |
| partyend | End date MM-DD | 11-02 |
| buffname | Buff name (internal key) | Happy Halloween |
| buffcolor | Buff name with colours | `` `$H`)appy `$H`)appy Halloween `` |
| buffwearoff | Wear-off message | Halloween is over! |

## Player preferences
None.

## Hooks
- `forest-victory-xp` – adds the XP bonus.
- `newday` – applies the reminder buff.

## Database & files
None.

## Notes
- The buff has no stat effect; its `schema` is `modules-donation`, so translations come from the wrong namespace.
- Date ranges across New Year do not work.
