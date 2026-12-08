# Vending Machine

`improbable-island/modules/vendingmachine.php` · **Category:** Village · **Version:** 2011-12-28 1.0.0 · **Author:** Cousjava
**Requires:** None declared (needs cityprefs, staminasystem)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A community-written gamble: a battered vending machine in one outpost where players pay Requisition (gold) for random results. It was built from a tutorial example module and is largely broken: most of its buttons link to a module called `example`. Not ready for use.

## What it does
- The machine appears in the village tavern nav of the outpost whose cityprefs id matches the `location` setting.
- The main page offers **Pay 10 / 50 / 100 req** and **Shake the machine**, but all four links point to `runmodule.php?module=example&op=…`, not to this module.
- If the 10-Req option were reached: 1% chance of a cigarette (gem, only when `playedtoday` is 1), otherwise 20% refund, 20% nothing, 19% 50 Req back, 20% a pickpocket takes 5–25 Req, 20% the player hurts their fist and is offered a blue potion (Stamina +2,500).
- The 50 option: 10% chance of a cigarette and 250 Req, otherwise poisoned cake (-10 HP regen every round, permanent buff). The 100 and shake options: 90% +5,000 Stamina, 10% -50,000 Stamina. None of these takes money.
- The machine is meant to move to a random outpost every `daysstationary` game days.

## Settings
| Setting | Description | Default |
|---|---|---|
| location | ID of the village it is in | 1 |
| daysstationary | Game days the machine stays in one place | 42 |
| daysinplace | Game days in the current location | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| playedtoday | Times the player has used the machine today | 0 |

## Hooks
- `village` – adds the link in the right outpost.
- `newday` – meant to move the machine; resets `playedtoday`.

## Database & files
None. Reads `cityprefs`.

## Notes
- The newday code calls `mysql_query()` / `mysql_result()` (removed in PHP 7) with a query missing `SELECT`, and stores `location` and `daysinplace` with `set_module_pref` instead of `set_module_setting`, so the machine never moves.
- `drinkblue` has no `break`, so it falls through into the 50-Req case; it also calls `addstamina()` without loading the Stamina library.
- The fist injury reports 20 HP lost but never removes it. Losing to the pickpocket can take gold below zero.
- The 50/100 options and the shake option never charge the player and use `playedtotal`, which is not declared.
- The exit link points to `module=labs`.
