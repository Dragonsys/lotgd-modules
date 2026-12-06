# Fund Drive Indicator

`modules/funddrive.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None

## Summary
Shows a monthly donation-goal indicator (text, bar or medallion graphic) next to the PayPal donation button in the page footer, based on donations recorded in the payment log.

## What it does
- Adds the indicator into the footer's PayPal area on every page.
- Progress = (sum of `paylog` amounts for the target month of the current year + `baseamount`, minus PayPal fees if `deductfees`) / `goalamount`. The query is cached for 10 seconds and the cache is cleared on each donation.
- Display options:
  - text: `indicatorText` + percent, optionally "($current/$goal)";
  - bar: 150 px yellow-on-red bar, all green at 100%;
  - graphic: a medallion image filled red/yellow, green at 100%.
- Offers `funddrive_getpercent` as a hook so other modules (e.g. `funddriverewards`) can read the percentage.

## Settings
| Setting | Description | Default |
|---|---|---|
| indicatorText | Indicator Text | Fund drive: |
| baseamount | Base amount (positive for donations not registered with the site / negative for expenses) | 0 |
| goalamount | Goal amount of profit | 5000 |
| targetmonth | Month to watch (blank = always the current month) | (current month) |
| usebar | Graph display: None, Bar, Graphic | Bar |
| usetext | Display the text as well? | Yes |
| showdollars | Display dollar amounts in the text? | Yes |
| deductfees | Deduct PayPal fees from the amount? | No |

## Player preferences
None.

## Hooks
- `everyfooter` — adds the indicator to the footer PayPal area.
- `donation` — clears the cached totals.
- `funddrive_getpercent` — returns the current percent in `percent`.

## Database & files
- Reads the core `paylog` table. No tables of its own.
- The Graphic mode uses `images/Medallion-Red.gif`, `Medallion-Yellow.gif`, `Medallion-Green.gif` and `images/trans.gif`; these images are not in this repository.

## Notes
- A `goalamount` of 0 causes a division by zero.
- With `usetext` off and `usebar` None, `$res` is never set (undefined variable).
- `targetmonth` always uses the current year.
- None of the settings have a `,title` header row.
