# City Funds

`classic-lotgd/cityfunds.php` · **Category:** Cities · **Version:** 20070207 · **Author:** Sixf00t4
**Requires:** cityleaders 20060210
**Source:** Cities__cityleadersandfunds.zip from dragonprime-reborn.ca

## Summary
An add-on to City Leaders that gives each city a treasury: players can donate gold or gems, the elected leader can set a daily tax on citizens, and the Hall of Fame lists the richest cities.

## What it does
- **City hall** (cityleaders): "Donate funds" lets any player give gold or gems to the city they are standing in. Amounts are clamped to 0..what the player carries. Each donation is logged to the debuglog and posted as a line in the city's donation log (`cityfunds-<cityid>` commentary).
- **Leader chambers**: "City funds" shows the treasury and the donation log; "Tax rate" lets the leader set a tax percentage. Other modules can add options through the `cityfunds` hook.
- **New day**: if the player's home city (cities module `homecity`) has a tax between 1 and 100, that percentage of the player's gold in hand plus bank is taken (bank first, then hand) and added to the city's gold, with a message naming the leader's title.
- **Hall of Fame**: "Richest Cities" lists cities with gold > 0 in rank order (names only, no amounts).

## Settings
None.

## Player preferences
None.

City preferences (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| tax | Tax rate (percent) | 0 |
| gold | City's gold | 0 |
| gems | City's gems | 0 |

## Hooks
- `cityleaders`: "Donate funds" link in the city hall.
- `cityleaders-leader`: "City funds" link in the leader chambers.
- `newday`: collects tax.
- `footer-hof`: "Richest Cities" link.
- Provides hook: `cityfunds` (extra options on the funds page).

## Database & files
Module objprefs of type `city`; commentary sections `cityfunds-<cityid>`. Uses `modules/cityprefs/lib.php`.

## Notes
- The tax form accepts any value; only 1–100 is applied at new day. Tax is taken on bank plus hand gold every day, which can drain players quickly at high rates.
- The `tax2` step does not check again that the player is the leader; it trusts that only the leader chambers link to it.
- The Hall of Fame orders by the text `value` column, so the ranking is alphabetical rather than numeric (e.g. "900" ranks above "1000").
- The treasury is only filled; nothing in this module spends it.
