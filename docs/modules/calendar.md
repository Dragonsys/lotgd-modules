# Calendar

`classic-lotgd/calendar.php` · **Category:** General · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None

## Summary
Adds an in-game fantasy calendar (named months and weekdays) that advances one day per game day and is announced on new day and in the village.

## What it does
- On install, if no month is set, picks a random month (1–13), day (1–30), weekday (1–8) and year (1–3000).
- Each game day (once per server game day), the day advances; months roll over after `dayspermonth`, years after `monthsperyear`, weekdays cycle through `daysperweek`.
- On each player's new day: "Today is <weekday>, <day> <month> in the year <year>."
- In village descriptions: "A passerby remarks that today is ...". A village can supply its own wording via a `calendar` entry in the village-desc args.
- Month names (up to 15): Estoran, Kodeturselv, Saliern, Berylin, Umbrolo, Melloch, Morbidan, Verdaege, Amontille, Gwyndri, Sithil, Pentiori, Ornessi, Cresnet, Fueshner. Weekday names (up to 10): Erstedaei, Kendaei, Deimsdaei, Jacepdaei, Verdaei, Komodaei, Samodaei, Hennudaei, Boiisdaei, Ghulsdaei.
- Admins can edit the current date in module settings; the name fields update automatically.

## Settings
| Setting | Description | Default |
|---|---|---|
| monthsperyear | Months per year (1–15) | 13 |
| dayspermonth | Days per month (20–50) | 30 |
| daysperweek | Days per week (1–10) | 8 |
| curMonth | Current month | random on install |
| curMonthName | Name of current month (view only) | derived |
| curDay | Current day of month | random on install |
| curWkday | Current weekday | random on install |
| curWkdayName | Name of current weekday (view only) | derived |
| curYear | Current year | random on install |

## Player preferences
None.

## Hooks
- `newday-runonce` – advances the date.
- `newday` – tells the player the date.
- `village-desc` – passerby date line.
- `changesetting` – keeps month/weekday names in sync when edited.

## Database & files
None.

## Notes
- Other modules can read the date from its settings (`curMonth`, `curDay`, etc.).
- Empty `calendar_runevent` and `calendar_run` functions are dead code.
- Install randomises within the default 13 months / 30 days / 8 weekdays regardless of settings.
