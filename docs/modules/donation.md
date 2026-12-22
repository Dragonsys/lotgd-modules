# Donation Bar

`classic-lotgd/donation.php` · **Category:** Administrative · **Version:** 1.82 · **Author:** Billie Kennedy, Danilo Stern-Sapad, Nicholas Moline, Excalibur
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Shows a monthly donation goal progress bar under the PayPal buttons, and gives every player perks (healing discount, extra forest fights, a defence buff) once this month's donations reach the goal.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The donation-goal bar and perks read PayPal income, which Resurrection never records. The totals come from the `paylog` table filled by `payment.php`, which is removed in the Resurrection v1.1.0 source (`docs/CHANGES-FROM-1.1.2.md:19`, payments disabled). The bar goes into the {paypal} area, which `page_footer()` always empties (`lib/pageparts.php:301-304`). The goal is never reached, so no perks are given.

## What it does
- **Footer**: under the PayPal links, shows `donatetext`, the goal amount (if `show_goal`), a coloured progress bar, the percentage (if `use_precent`), and the dollar amount received this month (if `show_current`). The total is this calendar month's sum of `amount − txfee` from the core `paylog` table, compared with `need`.
- **Rewards once the goal is reached** (for all players, donors or not):
  - Healing discount (if `globalheal`): 1% off per 1% over the goal, capped at `maxhealdiscount` (10%).
  - Buff (if `global_buff`, and only when `globalturns` is also on): on each new day a buff named `buffname` with defence multiplier `buffdef` for `buffturns` rounds.
  - Extra forest fights (if `globalturns`): 1 per 10% over the goal, capped at `maxturns` (2). See Notes – this part does not work.

## Settings
| Setting | Description | Default |
|---|---|---|
| donatetext | Text to display explaining donations | (empty) |
| need | Amount needed per month | 100 |
| show_current | Show how much you already have for the month? | 0 |
| color_bar | Colour of the bar | blue |
| bg_bar | Colour of the remainder of the goal | white |
| use_precent | Show a percentage | 1 |
| show_goal | Show the monthly goal? | 1 |
| globalheal | Give all players a healing discount once the goal is reached? | 1 |
| maxhealdiscount | Maximum healing discount in percent (0 = no max) | 10 |
| globalturns | Give extra forest fights once the goal is reached? | 1 |
| maxturns | Maximum number of extra turns (0 = no max) | 2 |
| global_buff | Give a buff to all players? | 1 |
| buffdef | Defence multiplier of the buff | 1.0 |
| buffturns | How many rounds the buff lasts | 50 |
| buffname | Buff name | Gift of the Gods |
| buffcolor | Buff name with colour | `$Gift of the Gods |
| buffwearoff | Wear-off message | Your boon from the Gods wears off. |
| buffmessage | Round message | The Gods shield you from your foe. |

## Player preferences
None.

## Hooks
- `everyfooter` – adds the bar to the PayPal area.
- `healmultiply` – healing discount.
- `newday` – buff and extra forest fights.

## Database & files
Reads the core `paylog` table twice per page view.

## Notes
- The `newday` hook has no `global $session`, so the extra forest fights are announced but never actually added.
- The buff is only given when `globalturns` is on, because its code sits inside that check. With the default `buffdef` of 1.0 the buff has no effect.
- The query uses `GROUP BY month DESC`, which MySQL 8 no longer accepts.
- The bar cells use percentage numbers as pixel widths in a 70px table.
- Defines global functions `get_percent()` and `get_have()`, which can clash with other modules using the same names.
