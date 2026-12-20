# Dwellings PvP

`classic-lotgd/dwellings_pvp.php` · **Category:** Dwellings · **Version:** 1.2 · **Author:** Chris Vorndran
**Requires:** dwellings 1.0
**Source:** Dwellings__dwellings_pvp.zip from dragonprime-reborn.ca

## Summary
Allows player-vs-player attacks on characters sleeping in dwellings, and lets dwelling owners hire guards that make their dwelling immune.

## What it does
- **Attacking**: in the Dwellings Registry, occupied dwellings in the player's village show "Slay (N)" when the player has PvP fights left, the type allows PvP, there is no guard, and N sleepers are within the type's level band (default 2 above to 1 below). The roster uses core PvP rules (immunity days, minimum experience, same-IP/ID exclusion, PvP timeout) and, with `pvpimmunity`, only willing players. Victory/defeat use core `pvpvictory`/`pvpdefeat` with "<village> Dwellings" as the place; buffs are suspended.
- `altlist` hides names behind DK titles and removes bio links in the roster.
- **Guards**: Dwelling Management shows the guard contract. Owners can pay the type's guard cost (default 50,000 gold and 100 gems) in instalments (overpayment refunded if `refund`), or pay in one go. A guard lasts `guard-length` game days (default 14). With `whatif` and per-dwelling auto-purchase on, an expiring guard is renewed from the dwelling's coffers. Owners are mailed a day before expiry.
- **PvP count**: on the core PvP page for the "Inside dwelling" location, counts attackable sleepers.

## Settings
| Setting | Description | Default |
|---|---|---|
| refund | Refund if the player overpays | Yes |
| altlist | Alternate listing (mask names with DK title, no bio link) | No |
| whatif | Auto-renew guards when their time runs out | Yes |

## Player preferences
None. Object prefs:

Dwelling types: `pvp` (allow PvP, Yes), `top-band` (2), `bottom-band` (1), `buy-guard` (allow guards, Yes), `cost-gold` (50000), `cost-gems` (100), `guard-length` (14).

Dwellings: `gold-paid` (0), `gems-paid` (0), `bought` (guard active, 0), `isauto` (auto-renew, 0), `run-out` (days left, 0).

## Hooks
- `dwellings-list-interact` – "Slay (N)" link.
- `dwellings-management` – guard info and payment links.
- `newday-runonce` – counts down guards, mails owners, auto-renews from coffers.
- `newday` – tells the owner about their guard.
- `pvpcount` – sleeper count for the dwellings location.

## Database & files
Code in `modules/dwellings_pvp/install.php`, `dohook/`, `run/case_attack_list.php`, `case_auto.php`, `case_manage.php`. Uses core `lib/pvpsupport.php` and `lib/pvplist.php`.

## Notes
- The `pvpcount` SQL has an unbalanced parenthesis (`AND age>$days OR … OR experience>$exp)`), so it fails whenever that hook runs for the dwellings location. The hook also sets `handled` for every location, not only the dwellings one.
- The "finalize your contract" link uses `subop=final`, which the manage page does not handle, so it does nothing.
- Renewing a guard resets the remaining days to the full length instead of adding to them.
- Guard instalments use `abs(httppost(...))` without an integer cast; non-numeric input errors on PHP 8.
- The `newday` hook only looks at the owner's first dwelling.
