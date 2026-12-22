# Server Cost Log

`classic-lotgd/servercostlog.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A grotto tool for the server owner to record hosting payments and compare them month by month against PayPal donations in the core `paylog`. Admin-only bookkeeping; no player impact.

## Resurrection compatibility
**Not planned for conversion.** Owner bookkeeping.

## What it does
- **Grotto**: megausers get "Servercost Log" under Actions.
- **View** (default): table of entries for the selected month (date, type, amount, details). Month navs list every month with its total cost.
- **Enter Payment**: form with date (pre-filled with now), type (Monthly Regular Payment / One-Time Payment), amount (in the `paypalcurrency` game setting) and details; saved into the table.
- **Check Monthly Balance**: per month, paylog income (amount minus fees) minus recorded costs, coloured green/grey/red, plus a grand total.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` (priority 70) – grotto nav for megausers.

## Database & files
Creates table `servercostlog` (servercostid, date, type, amount float(9,2), comment). Reads core `paylog`.

## Notes
- **Security (admin-only):** the save form's POST fields go into the `INSERT` unescaped, so a quote in the details breaks the query and the fields are SQL-injectable by whoever can reach the form. The run page does not check superuser rights again either; it counts on the link being offered only to megausers.
- **PHP 8:** the balance page uses `each()`, which was removed in PHP 8.
- The megauser check `superuser & SU_MEGAUSER == SU_MEGAUSER` has wrong operator precedence; it works only because `SU_MEGAUSER` is 1.
- An entry with a type other than 1 or 2 leaves `$type` undefined in the view.
- Uninstall keeps the table.
