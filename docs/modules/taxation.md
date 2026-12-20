# Taxation System

`classic-lotgd/taxation.php` · **Category:** General · **Version:** 2.0 · **Author:** Sneakabout
**Requires:** None declared; uses settings of the townfinance and cities modules if present
**Source:** taxelectfin98.zip from dragonprime-reborn.ca

## Summary
Taxes players' bank balances on each new day (tax-free allowance, low and high bands, optional "redistribution" cap) and adds a forest event at the tax office where players can steal gold, read the tax rules, or be caught for tax avoidance. Tax income goes to the townfinance module's treasury.

## What it does
- **New day** (only if `taxon`):
  - Bank under `taxfree`: no tax; with `rebate`, a refund of 1% of tax paid (10–500 gold) into the bank.
  - Bank under `highlow`: `lowrate`% of the amount above `taxfree`.
  - Above `highlow` (redistribution off): low rate on the band plus `highrate`% above `highlow`.
  - Redistribution on and bank above `highestgold`: 10% of gold on hand and in the bank is taken.
  - Players whose home city is townfinance's `hightaxtown` lose their allowances; `notaxtown` is meant to be exempt.
  - Players carrying more than 1000 gold on hand are flagged for tax avoidance.
  - 90% of the tax is added to townfinance's `totalcash`.
- **Forest event** (chance 100): if `taxman` is off, the player is shoved away. Otherwise they may enter or snoop:
  - Flagged tax avoiders are caught: all gold on hand and half the bank are confiscated.
  - Otherwise random outcomes: chased off (half HP, -1 turn), steal 20–300 or 300–900 gold (from the treasury), read the current tax rules, see a tax record, or (snooping, 1 in 15) fight a Tax Office Guard (level-matched, 80% attack/defense, 50% of your max HP; costs a turn) for 90–level x 100 gold.

## Settings
| Setting | Description | Default |
|---|---|---|
| taxon | Is the tax active? | 0 |
| taxfree | Tax-free amount | 5000 |
| lowrate | Low rate (%) | 15 |
| highrate | High rate (%) | 30 |
| highlow | Top limit for the low rate | 10000 |
| redistribution | Is there an upper gold limit? | 0 |
| highestgold | The gold limit | 25000 |
| taxman | Is the taxman in the forest active? | 0 |
| rebate | Is there a rebate? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| taxavoidance | Has this player avoided tax? | 0 |
| taxpaid | Tax paid so far | 0 |

## Hooks
- `newday` – collects tax.
- `validatesettings` – checks `taxfree < highlow < highestgold`.
- Event hook `forest` – chance 100.

## Database & files
No tables. Helpers: `modules/lib/taxation_event.php` (forest event), `modules/lib/taxation.php` (guard fight).

## Notes
- The tax-avoidance check compares gold to `goldinhand`, which is not a core account field, so anyone holding more than 1000 gold at new day is flagged, and the `notaxtown` exemption never works (`$notax==1` is a comparison, not an assignment).
- With redistribution on, players with bank balances between `highlow` and `highestgold` pay no tax at all; above the limit, the recorded tax and treasury credit are the player's entire wealth instead of the 10% taken.
- The "Return to the Forest" link on the first event page is `forest.php?op==leave` (double `=`), which matches no branch and leaves the player on an empty page.
- Losing the guard fight takes the player's gold but does not mark them dead.
- The tax-record outcome reads `taxpaid` as a module setting instead of the player pref, so it shows a blank amount.
- The forest event fires at chance 100 even when `taxon` is off.
