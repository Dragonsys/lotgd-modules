# Datenerfassung Verbrauch

`classic-lotgd/statistics.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Christian Rutsch
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
"Consumption data collection": counts per day how often weapons, armour, drinks and kitchen items are bought, and shows the counts to megausers. A simple economy-tracking tool; its interface is in German.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: it only has German purchase counts.

## What it does
- Each time the weapon or armour shop page is shown with an `id` in the URL, it adds 1 to that day's count for item level `id % 15` (0 counted as 15). The same happens for the `wayofthehero` forge pages (`op2=forgeweapon` counts as weapon, otherwise armour; item id from `op3`).
- Drinks: counts `id` on drinks pages with `act=buy`. Kitchen: counts the `op` value on kitchen pages (except empty and `food`).
- Megausers get **Statisken** under Admin Tools in the grotto. The page lists every recorded date as a nav; choosing one shows the counts per type and value for that day. Without a date it shows, per type and value, the total sold, the number of days with sales, and the average per day.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-weapons`, `footer-armor` – count weapon/armour purchases by level.
- `footer-drinks` – count drink purchases (needs the `drinks` module).
- `footer-kitchen` – count kitchen orders (needs a `kitchen` module).
- `footer-wayofthehero` – maps the forge pages of a `wayofthehero` module to weapon/armour counts.
- `superuser` – adds the grotto link for megausers.

## Database & files
Creates table `statistics` (type, value, date as `Ymd`, count; primary key type+value+date).

## Notes
- The queries use the bare table name `statistics` while install creates `db_prefix("statistics")`, so the module breaks on installs with a table prefix.
- Counts are triggered on any page load with the parameter, not only on a successful purchase (for example a "not enough gold" page still counts).
- Values from the query string (`id`, `op`, `act`, `date`) go into SQL unescaped; forced navigation limits them to links the game offered, but escaping would be safer. The run page does not check superuser rights again.
- Umlauts in nav texts ("Zurück", "wählen") are in Latin-1 and display garbled on a UTF-8 server; the nav "Statisken" is a typo for "Statistiken".
- `footer-wayofthehero` and `footer-kitchen` refer to modules from German servers that may not be installed.
