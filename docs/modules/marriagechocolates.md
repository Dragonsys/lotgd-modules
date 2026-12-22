# Chocolates for Marriage

`classic-lotgd/marriagechocolates.php` · **Category:** Marriage · **Version:** 1.0 · **Author:** CortalUX, overhauled by Oliver Brendel
**Requires:** marriage 1.0 (the "overhauled by Oliver Brendel" version)
**Source:** marriage0.zip from dragonprime-reborn.ca

## Summary
An example plug-in that adds "Buy someone some chocolates" as a flirt action in the Loveshack of the overhauled marriage module. It does nothing with the CortalUX marriage 3.2 in this repo.

## Resurrection compatibility
**Not planned for conversion.** I decided against converting the chocolates plug-in. It only works with a marriage module, and none of those are planned.

## What it does
- When the overhauled marriage module's Loveshack fires the `marriage-items` hook, this adds a "Buy someone some chocolates" nav (under Flirt Actions) and supplies the item's mail title, mail text, cost (`cost-chocolates` gold), flirt points (`points-chocolates`) and the text shown to the buyer. Optionally adds it to the JavaScript quick-select list.
- The purchase itself (gold check, points, mail) is handled by the marriage module's Loveshack code.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost-chocolates | Gold the chocolates cost | 60 |
| points-chocolates | Flirt points the chocolates give (0 = no bonus) | 15 |
| shortcut | Show chocolates in the JavaScript shortcut at flirt selection | 1 |

## Player preferences
None.

## Hooks
- `marriage-items` – registers the chocolates flirt item.

## Database & files
None. `marriagechocolates_run()` is empty.

## Notes
- The `marriage-items` hook exists only in the overhauled/expanded marriage versions (e.g. the copy in `modules/marriageitems/marriage/loveshack.php`); `modules/marriage.php` 3.2 never calls it, so this module is inert there.
- Sets `override_forced_nav` for no reason (it has no pages).
- Uses short open tags (`<?`), which fail where `short_open_tag` is off.
